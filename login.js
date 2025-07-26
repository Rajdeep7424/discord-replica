let email=document.getElementById('email');
let password=document.getElementById('password');

let btnSubmit=document.getElementById('submit');
console.log(btnSubmit);
function login() {
    const formData = {

        email: email.value,
        password: password.value
    };
    console.log(formData);
    fetch('Backend/handle_login.php', {
            method: 'POST', headers: {
                'Content-type': 'application/json',
            }, body: JSON.stringify(formData)
        }
    ).then(res => res.json()).then(
        (data) => {
            if (data.status == 'success') {

                sessionStorage.setItem('user',JSON.stringify({
                    username:data.username,
                    name:data.name,
                    image:data.image,
                    id:data.id
                }));
                localStorage.setItem('accountInfo',JSON.stringify(
            {username:data.username,
                name:data.name,
                image:data.image,
                id:data.id
            }));
                console.log(data);
                window.location.href = "index.php";
            }else if(data.status === 'error') {
                console.log(data);

            }
    })
}
btnSubmit.addEventListener('click', e => {
        console.log(btnSubmit);
        e.preventDefault();
        login();

    });

const togglePass = document.getElementById('togglePass');
const pass = document.getElementById('password');
togglePass.addEventListener("click",function(){
    const type = pass.getAttribute("type") === "password"?"text":"password";
    pass.setAttribute("type",type);
    this.classList.toggle("bi-eye");
});