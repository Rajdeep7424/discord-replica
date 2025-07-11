let users = ["Rajdeep", "MiG", "Anshika", "Prerna"];
let userAvatar = "https://random-image-pepebigotes.vercel.app/api/random-image";
let insertBeforeElement = document.querySelector(".left").children[1];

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
