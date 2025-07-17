
let users = ["Rajdeep", "MiG", "Anshika", "Prerna"];
let userAvatar = "https://random-image-pepebigotes.vercel.app/api/random-image";
let insertBeforeElement = document.querySelector(".left").children[1];
let settingIcon = document.querySelector("#setting");
let logoutButton = document.querySelector("#logout");

// Assign Event Listeners

settingIcon.addEventListener("click", () => {
    document.querySelector(".setting-panel").classList.toggle("settings-hidden");
})
logoutButton.addEventListener("click", () => {
    console.log("Logout");
    window.location.href='Backend/handle_logout.php';
})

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
let getChats = async ()=>{
    fetch('Backend/get_messege.php').then((response)=>{
        if(!response){
            throw new Error("Could not load chats");
        }
        return response.json();

    }).then((a)=>{
      handleChat(a.messeges);
    });
    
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
        console.log("Clicked on friend: " + username);
        getChats();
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
handleLoadFriends();