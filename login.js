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
                sessionStorage.setItem('session_token',data.session_token);
                sessionStorage.setItem('user',JSON.stringify({username:data.username,name:data.name
                ,sid:data.sid
                }));
                // window.location.replace('index.html');
                window.location.href = "index.php";
            // }else if(data.status == 'error') {
                console.log(data.message);
            }
    })
}
btnSubmit.addEventListener('click', e => {
        console.log(btnSubmit);
        e.preventDefault();
        login();

    });

