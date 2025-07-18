let email=document.getElementById('email');
let password=document.getElementById('password');
let username=document.getElementById('username');

let btnSubmit=document.getElementById('submit');
function register() {
    const formData = {

        email: email.value,
        password: password.value,
        username: username.value,
    };
    console.log(formData);
    fetch('Backend/handle_register.php', {
            method: 'POST', headers: {
                'Content-type': 'application/json',
            }, body: JSON.stringify(formData)
        }
    ).then(res => res.json()).then(
        (data) => {
            if (data.status == 'success') {
                email.value = '';
                password.value = '';
                username.value = '';
                document.getElementById('form-h2').innerText = 'Account Created Successfully';
                document.getElementById('form-p2').innerText = 'Redirecting to Login page' ;
                setTimeout( ()=>{
                    window.location.href = 'login.php';
                },3000)



                // window.location.replace('index.html');
                // window.location.href = "index.php";
                }else if(data.status == 'error') {
                document.getElementById('form-h2').innerText = data.error;

            }
        })
}
btnSubmit.addEventListener('click', e => {
    console.log(btnSubmit);
    e.preventDefault();
    register();

});

