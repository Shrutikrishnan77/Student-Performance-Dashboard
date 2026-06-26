function login(){

let role = document.getElementById("role").value;
let username = document.getElementById("username").value.trim();
let password = document.getElementById("password").value.trim();


// TEACHER LOGIN
if(role === "teacher"){

    if(username === "admin" && password === "admin123"){

        window.location.href = "teacher.php";

    }
    else{

        alert("Invalid Teacher Login");

    }

}


// STUDENT LOGIN
else{

    let formData = new FormData();

    formData.append("username", username);
    formData.append("password", password);

   fetch("student_login.php",{ 
        method: "POST",
        body: formData
    })

    .then(res => res.text())

    .then(data => {

        console.log(data);

        if(data.trim() === "success"){

            localStorage.setItem("regNo", username);

            alert("Login Successful");

            window.location.href = "student.php";

        }
        else{

            alert("Invalid Student Login");

        }

    })

    .catch(err => {

        console.log(err);

        alert("Server Error");

    });

}

}