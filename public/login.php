<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .box {
            width: 350px;
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0073ff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Login</h2>

        <input id="username" type="text" placeholder="Username">
        <input id="password" type="password" placeholder="Password">

        <button onclick="login()">Login</button>

        <p id="msg"></p>
    </div>

    <script>
        function login() {
            let data = {
                username: document.getElementById("username").value,
                password: document.getElementById("password").value
            };

            fetch("../api/login.php", {
                    method: "POST",
                    body: JSON.stringify(data)
                })
                .then(r => r.json())
                .then(res => {
                    console.log(res); // debug

                    if (res.access_token) {
                        // token save karo
                        localStorage.setItem("auth_token", res.access_token);
                        window.location = "home.php";
                    } else if (res.error) {
                        document.getElementById("msg").innerHTML = res.error;
                    } else {
                        document.getElementById("msg").innerHTML = "Unknown error";
                    }
                });

        }
    </script>

</body>

</html>