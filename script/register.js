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
                console.log(data.message);

                // window.location.replace('index.html');
                // window.location.href = "index.php";
                }else if(data.status == 'error') {
                console.log(data.message);
            }
        })
}
btnSubmit.addEventListener('click', e => {
    console.log(btnSubmit);
    e.preventDefault();
    register();

});

