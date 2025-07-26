<?php
namespace MyApp;
use PDO;
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
require dirname(__DIR__) . '/Backend/connection.php';
require dirname(__DIR__) . '/Backend/functions.php';

class Chat implements MessageComponentInterface {
    protected $clients;
    protected $conversation;
    protected $pdo;
    protected $messageData;
    protected $replicantId;



    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->conversation = [];
        $serverName = "localhost";
        $username = "root";
        $password = ""; // Change this to your actual password if needed
        $db = "discord_replica";

        try{
            $dsn="msqli:host=$serverName;dbname=$db";
            $options=[
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->pdo = new PDO("mysql:host=$serverName;dbname=$db",$username,$password,$options);

            // $conn = mysqli_connect($serverName, $username, $password,"discord_replica");
        }
        catch(PDOException $e){
            $response = [
                'status' => 'error',
                'eror_code' => $e->getCode(),
                'messege' => $e->getMessage(),
                'type' => 'database connection'
            ];
            http_response_code(503);


        }


        echo "starting chat...\n";
    }

    public function onOpen(ConnectionInterface $conn) {
        // Store the new connection to send messages to later
        $this->clients->attach($conn);
        $conn->user_id = null;


    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg,true);
            var_dump( $data);
        if($data['action'] === 'auth'){
            $from->user_id = $data['userId'];
            return;
        }
        if (!$from->user_id)return;


        switch ($data['action']):
            case 'start_conversation':
                $replicant_id = $data['with_user'];
                $conversationId = generateConversationId($replicant_id,$from->user_id);
                echo $conversationId;

                $exists = $this->pdo->prepare("SELECT COUNT(*) FROM conversations WHERE id = ?")->execute([$conversationId]);

                if (!$exists){
                    $this->pdo->prepare('INSERT INTO conversations (user1_id,user2_id, id) VALUES (?,?,?)')->execute([$from->user_id,$replicant_id,$conversationId]);

                }
                $from->send(
                    json_encode(['action'=> 'conversation_ready','cid'=>$conversationId])
                );
                break;

            case 'send_message':
                $conversationId = $data['cid'];
                $content = $data['content'];

                $valid = $this->pdo->prepare("SELECT COUNT(*) FROM conversations WHERE id= ? AND (user1_id = ? OR user2_id = ? )")->execute([$conversationId,$from->user_id,$from->user_id]);
                if (!$valid){
                    $from->send(json_encode(['error' => 'Not in conversation']));

                    return;
                }
                $messegeId= '0';
                $this->messageData = ['action' => 'new_message','cid'=> $conversationId,
                    'senderId' => $from->user_id,'content' => $content,'messegeId' => $messegeId
                    ];
                break;

            default:
                break;
            endswitch;





        $numRecv = count($this->clients) - 1;
        echo sprintf('Connection %d sending message "%s" to %d other connection%s' . "\n"
            , $from->resourceId, $msg, $numRecv, $numRecv == 1 ? '' : 's');

        foreach ($this->clients as $client) {
            if($client->user_id === $from->user_id || $client->user_id === $replicant_id){
                $client->send(json_encode($this->messageData));
            }
//                $client->send($msg);
            if ($from !== $client) {
                // The sender is not the receiver, send to each client connected
            }
        }
    }

    public function onClose(ConnectionInterface $conn) {
        // The connection is closed, remove it, as we can no longer send it messages
        $this->clients->detach($conn);

        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";

        $conn->close();
    }
}