





let users = ["Rajdeep", "MiG", "Anshika", "Prerna"];
let userAvatar = "https://random-image-pepebigotes.vercel.app/api/random-image";
let insertBeforeElement = document.querySelector(".left").children[1];
let settingIcon = document.querySelector("#setting");
let logoutButton = document.querySelector("#logout");
let startChat = document.querySelector(".st-wrapper");
let startChatContainer = document.querySelector(".start-chat-container");
let chatSearch = document.querySelector("#start-chat");
// if(document.cookie === 'friends'){
//     friends = JSON.parse(localStorage.getItem("friends"));
// }
let currentCid = null;


// Assign Event Listeners


chatSearch.addEventListener("input", throttle(
    function() {

    console.log(chatSearch.value);

    let div = document.getElementById("csr");
    div.innerHTML = '';
    if (chatSearch.value == "") {
        return;
    }

    // console.log(eb.keyCode);
    fetch('Backend/handleSearchFriend.php',{
        method: 'POST',headers:{
            'Content-type': 'application/json'
        },body: JSON.stringify({chatSearch: chatSearch.value})
    }).then(res => res.json()).then(data =>{
        if (data.length > 0){
            data.forEach(e => {
                // console.log(e.name);
            let div1 = document.createElement('div');
            let div2 = document.createElement('div');
            let div3 = document.createElement('div');
            let img = document.createElement('img');
            let lazyImg = document.createElement('img');



            div1.className = "s-results";
            div2.innerText = e.name;
            div3.innerText = e.username;
            img.src = 'resources/0.png';
            lazyImg.src = e.image;


            lazyImg.onload=() =>{
                img.src = lazyImg.src;
            }

            img.style.width = "50px";
            img.style.height = "50px";
            img.style.borderRadius = "50%";

                div1.appendChild(img);
                div1.appendChild(div2);
                div1.appendChild(div3);

                div.appendChild(div1);
            })
        }})
},700));


settingIcon.addEventListener("click", () => {
    document.querySelector(".setting-panel").classList.toggle("settings-hidden");
})
logoutButton.addEventListener("click", () => {
    console.log("Logout");
    window.location.href='Backend/handle_logout.php';
})
startChatContainer.children[0].addEventListener("click", () => {
    console.log("StartChat");
    startChatContainer.classList.toggle("hidden")
    // startChatContainer.removeEventListener("click", `() => {})
})
startChat.addEventListener("click", () => {
    console.log("StartChat");
    startChatContainer.classList.toggle("hidden");
    });



for(const a of users){
    let user=document.createElement("div");
    user.className="tooltip";
    let userTip=document.createElement("span");
    userTip.className="tooltiptext";
    userTip.innerText=a;
    user.appendChild(userTip);
    let userImg=document.createElement("img");
    userImg.src = `${userAvatar}?t=${Math.random(0,1000)}`;
    let sideBarAnimation = document.createElement("div");
    sideBarAnimation.className = "side-bar-animation";
    user.appendChild(sideBarAnimation);
    userImg.width=40;
    userImg.height=40;
    userImg.style.borderRadius="10px";
    user.appendChild(userImg);
    document.querySelector(".left").insertBefore(user,insertBeforeElement);
}
let getChats = async (id)=>{
    if(ws !== null){
        ws.send(JSON.stringify({
            action:'start_conversation',
            with_user:id}));
    }
    
}
let loadFriends = (users) => {
for( let a of users){
    let friend = document.createElement("div");
    friend.className = "friend";
    let friendImg = document.createElement("img");
    let div = document.createElement("div");
    div.className = "friend-name-wrap";
    let username = a.username
    friendImg.src = a.image;
    friendImg.width = 40;
    friendImg.height = 40;

    let friendName = document.createElement("span");
    friendName.innerText = a.username;
    let friendRemoveFromChat = document.createElement("img");
    friendRemoveFromChat.src = "resources/remove.svg";
    friendRemoveFromChat.width = 20;
    friendRemoveFromChat.height = 20;
    friendRemoveFromChat.className = "remove-from-chat";


    friend.appendChild(div);
    div.appendChild(friendImg);
    div.appendChild(friendName);
    friend.appendChild(friendRemoveFromChat);
    document.querySelector(".q1").appendChild(friend);
    friend.id = a.id;

    friend.addEventListener('click',()=>{
        console.log("Clicked on friend: " + username +"  "+a.id);
        getChats(a.id);
        // Here you can add functionality to open a chat with the friend
    });


}
}
function failedUsers(){
    let friend = document.createElement("section");
    friend.innerText = "Could not load Messeges"
    friend.style.alignSelf = "flex-start"
    friend.style.color = "white"
    let btn = document.createElement('button')
    btn.innerText = 'Retry'
    btn.classList = 'btn'
    document.querySelector(".q1").appendChild(friend);
    document.querySelector(".q1").appendChild(btn);
    
    btn.addEventListener("click",()=>{
        handleLoadFriends();


    })

}
function handleChat(m){
    let pdiv=document.querySelector('.conversation-content');
    
     
    console.assert()
    let div = document.createElement("div");
    div.className="chat-user"
    div.innerText = m[0].content;
    pdiv.firstElementChild.style.visibility = "hidden"
    pdiv.appendChild(div);
    pdiv.style.justifyContent = "flex-end";
}

async function handleLoadFriends(){
fetch('Backend/fetch_users.php').then(respone =>
{   
    if(!respone.ok){
        failedUsers();
        throw new Error("Network response was not ok");
    }
    return respone.json();
}
).then(users =>{
    loadFriends(users);
})}

function setAccountInfo(){
    let accountInfoName = document.querySelector("#aci-name");
    let accountInfoStatus = document.querySelector("#aci-status");
    let img = document.getElementsByClassName("aimg")[0];
    let accountInfo = JSON.parse(localStorage.getItem("accountInfo"));
    let lazyimg = document.createElement("img");
    if(accountInfo){
        accountInfoName.innerText = accountInfo.name;
        lazyimg.src = accountInfo.image;
        img.src = 'resources/0.png';

        lazyimg.onload=()=>{
            img.src= lazyimg.src}

    // accountInfoStatus.innerText = localStorage.getItem("status");
    }


}


function throttle(func,time){
    console.log(time)

    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(()=>{

            func.apply(this, args);
        },time)
}}

function connectToWebSocket() {
    return new WebSocket("ws://localhost:8080");
}


// Get the ESC icon element
const escIcon = document.querySelector(".esc");



// Add click event to hide settings panel
escIcon.addEventListener("click", () => {
    document.querySelector(".setting-panel").classList.add("settings-hidden");
});

// 1. First get a reference to the panel element
const settingPanel = document.querySelector(".setting-panel");

// 2. ESC key handler function
function handleEscKey(event) {
    if (event.key === "Escape") {
        // Check if panel is currently visible
        if (!settingPanel.classList.contains("settings-hidden")) {
            settingPanel.classList.add("settings-hidden");
            console.log("ESC key pressed - panel hidden"); // For debugging
        }
    }
}

// 3. Add event listener (make sure this runs after DOM loads)
document.addEventListener("DOMContentLoaded", function() {
    // Existing ESC icon click handler
    document.querySelector(".esc").addEventListener("click", function() {
        settingPanel.classList.add("settings-hidden");
    });

    // Add keyboard listener
    document.addEventListener("keydown", handleEscKey);

    console.log("Event listeners added"); // For debugging
});
setAccountInfo();
handleLoadFriends();
let uid = JSON.parse(localStorage.getItem("accountInfo")).id
console.log(uid )
let wsIsOpen =false;
ws = connectToWebSocket();
ws.onopen = ()=> {
    wsIsOpen = true;

ws.send(JSON.stringify({
    action:'auth',
    userId:uid
}));
console.log('sent')
}


ws.onmessage = (e) => {
let msg = JSON.parse(e.data);
    console.log(msg)
if(msg!==null){
    let chatDiv = document.querySelector(".conversation-content");
    if(msg.action === "conversation_ready"){
        currentCid = msg.cid;
        console.log(currentCid);
        chatDiv.innerHTML = "";
        let sendMsgInput =document.createElement('input');
        sendMsgInput.type = "text";
        sendMsgInput.placeholder = "Your Message Here" ;
        sendMsgInput.id = "sendMsgInput";
        sendMsgInput.style.placeSelf = "flex-end";
        sendMsgInput.addEventListener('keyup', (e)=>{
            if(e.key === "Enter"){
               if(sendMsgInput.value!==''){
                   ws.send(JSON.stringify({
                       action:'send_message',
                       cid: currentCid,
                       content: sendMsgInput.value

                   }))
               }

            }
        })
        chatDiv.appendChild(sendMsgInput);
        chatDiv.style.placeItems = "flex-end"
        }
        else if(msg.action === "new_message"){
        let newmsg = document.createElement("div");
        newmsg.innerText = msg.content;


        }
    }
}
