let users = ["Rajdeep", "MiG", "Anshika", "Prerna"];
let userAvatar = "https://random-image-pepebigotes.vercel.app/api/random-image";
let insertBeforeElement = document.querySelector(".left").children[1];

let friends = ["Gurjant","Aryan","Sahil","Aman","Sahil","Rajdeep","Arjan","Aman"];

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
let getPhotos = async ()=>{
    let response = await fetch("https://randomuser.me/api/?gender=male");
    let data = await response.json();
    let user = data.results[0];
    console.log(user.picture.large);
    return user.picture.large;

}
let loadFriends = (users) => {
for(a of users){
    let friend = document.createElement("div");
    friend.className = "friend";
    let friendImg = document.createElement("img");
    let div = document.createElement("div");
    div.className = "friend-name-wrap";
    
    friendImg.src = a.picture;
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
        console.log("Clicked on friend: " + users[friend.id].username);
        // Here you can add functionality to open a chat with the friend
    });


}
}



document.querySelector('.ai1').children[1].addEventListener('click',()=>{
    console.log("Yokoso")
    
})

console.log("Loading friends...");
async function handleLoadFriends(){
fetch('Backend/fetch_users.php').then(respone =>
{
    if(!respone.ok){
        throw new error("Network response was not ok");
    }
    return respone.json();
}
).then(users =>{
    console.log(users);
    loadFriends(users);  

})

}
handleLoadFriends();