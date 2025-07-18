<?php require "header.php";
//require 'Backend/index.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discord Replica</title>
    <link rel="stylesheet" href="css/index.css" >
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.cdnfonts.com/css/gg-sans-2" rel="stylesheet">
    <link href="css/setting.css" rel="stylesheet">
</head>
<body>

<div class="loading-screen"></div>
    <header>
        <i class="fa-solid fa-users fa-bounce" style="color: #9b9ca3;"></i>
        <p>Friends</p>
    </header>

    <main>
        <div class="hero">
<div class="nav-wraper">


            <aside class="left" aria-label="left-side-menu">
                <span class="b1 tooltip">
                    <div class="side-bar-animation"></div>
                    <i class="fa-brands fa-discord" style="color: #ffff; background-color: transparent;"></i>
                    <span class="tooltiptext">Direct Messages</span>
                </span>

                <span class="tooltip">
                    <i class="fa-solid fa-circle-plus fa-xl" style="color: #ffff;"></i>
                    <span class="tooltiptext">Add a Server</span>
                </span>

                <span class="tooltip">
                    <i class="fa-solid fa-compass fa-xl" style="color: #ffff;"></i>
                    <span class="tooltiptext">Discover</span>
                </span>

                <span class="tooltip">
                    <i class="fa-solid fa-download fa-xl" style="color: #ffff;"></i>
                    <span class="tooltiptext">Download Apps</span>
                </span>
            </aside>
                <aside class="nav" aria-label="navigation">
        

        <section class="st-wrapper" ><div class="Static-text">Find or start a conversation</div></section>

        <section class="q section-divider">
            <i class="fa-solid fa-users  fa-bounce" style="color: #9b9ca3;"></i>
            Friends
        </section>
        <section class="q">
            <i class="fa-solid fa-gauge-high" style="color: #9b9ca3;"></i>
            Nitro
        </section>
        <section class="q">
            <i class="fa-solid fa-store" style="color: #9b9ca3;"></i>
            Shop
        </section>
        <section class="q1">
            <div class="q11">
            <p class="direct-messege">Direct Messages</p>
            <i class="fa-solid fa-plus" style="color: #9b9ca3;"></i>
            </div>
        </section>
    </aside>
</div> 


            
<div class="ln">
    
<div class="ln1">
    <header class="w">
        
        <span class="e">
            <span class="r">
                <span class="q wh">
                    <i class="fa-solid fa-users fa-bounce" style="color: #9b9ca3;"></i>
                    <p>Friends</p>
                </span>
                <span class="q">Online</span>
                <span class="q">All</span>
                <span class="q">Pending</span>
                <span class="blue q">Add Friend</span>
            </span>
            <i class="fa-solid fa-comment"></i>
        </span>
        
    </header>
</div>



    
<div class="conversation-main">
    <div class="conversation">
        <div class="conversation-content">
            <div class="no-chats">There are no friends online at this time. Check back later!</div>
            
        </div>

    </div>
    <div class="active-members-panel">
        <div class="active-members">
            <h2>Active now</h2>
            <div class="active-member-list">
                <!-- Active members will be dynamically loaded here -->
            </div>
        </div>
    </div>

</div>
    
</div>
    
    <section class="aci">

        <span class="ais1">
            <img src="resources/image.png" alt="user-avatar"  class="aimg" >
            <span class="aci-s1">
                <p id="aci-name"></p>
                <p class="aci-status" id="aci-status">Hey! I'm using Discord</p>
            </span>
        </span>

        <span class="aig">
            <i class="fa-solid fa-microphone"></i>
            <i class="fa-solid fa-headphones"></i>
            <i class="fa-solid fa-gear" id="setting"></i>
        </span>

    </section>

            <section class="account-info-vc">
                <span class="ai1">
                    <span>
                        <p class="green">
                            <i class="fa-solid fa-wifi fa-rotate-by" style="--fa-rotate-angle: 45deg;"></i>
                            Voice Connected</p>
                            <p>Coding Panda</p>
                    </span>
                    <button>Click</button>
                    <span>
                        <i class="fa-solid fa-phone fa-rotate-by" style="--fa-rotate-angle: 135deg;"></i>
                    </span>
                </span>
                <span class="ai2">
                    <i class="fa-solid fa-video ai21" style="color: white;"></i>
                    <i class="fa-solid fa-desktop ai21" style="color: white;"></i>
                    <i class="fa-solid fa-gamepad ai21" style="color: white;"></i>
                    <img src="resources/party-horn.svg" class="ai21" alt="party-horn">
                </span>
                <span class="aim">
                    <span class="ais1">
                        <img src="resources/image.png" alt="user-avatar" width="40px" class="aimg" >
                        <span>
                            <p>MiG</p>
                            <i class="fa-solid fa-phone-volume fa-rotate-by" style="--fa-rotate-angle: -45deg; color: green;"></i>
                        </span>
                    </span>
                    <span class="aig">
                        <i class="fa-solid fa-microphone"></i>
                        <i class="fa-solid fa-headphones"></i>
                        <i class="fa-solid fa-gear" id="setting"></i>
                    </span>
                </span>
            </section>
        </div>
        


        <div class="setting-panel settings-hidden">
            <div class="settings-container">
                <i class="esc fa-regular fa-circle-xmark" style="color: #a2a0a0;"></i>
                <div class="settings-tab-container">
                    <input type="search" name="settings-search" id="settings-search" placeholder="Search">
                    <div class="settings-tabs">
                        <div class="settings-tab">
                            <span style="color: white">Settings</span>
                        </div>
                        <div class="settings-tab">
                            <span style="color: white">Profile</span>
                        </div>
                        <div class="settings-tab">
                            <span style="color: white">Appearance</span>
                        </div>
                        <div class="settings-tab">
                            <span style="color: white">Settings</span>
                        </div>
                        <div class="settings-tab logout">
                            <span class="logout"  id="logout">Log Out</span>
                        </div>
                    </div>
                </div>
                <div class="settings-description"></div>
                <div class="settings-escape"></div>
            </div>
        </div>
        
    </main>
<div class="start-chat-container hidden">

    <div class="start-chat-container-click"></div>


    <div class="start-chat">

        <input type="search" name="start-chat" id="start-chat" placeholder="Where would you like to go">
        <!-- <p>Previous Channels</p> -->
        <div class="chat-search-results "id="csr"></div>
    </div>

</div>

<script src="script/index.js"></script>

</body>

</html>