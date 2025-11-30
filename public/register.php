<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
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
            background: #222;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Create Account</h2>

        <input id="username" type="text" placeholder="Username">
        <input id="password" type="password" placeholder="Password">

        <button onclick="register()">Register</button>

        <p id="msg"></p>
    </div>

    <script>
        function register() {
            let data = {
                username: document.getElementById("username").value,
                password: document.getElementById("password").value,
            };

            fetch("../api/register.php", {
                    method: "POST",
                    body: JSON.stringify(data)
                })
                .then(r => r.json())
                .then(res => {
                    console.log(res); // debug ke liye
                    document.getElementById("msg").innerHTML = res.message || "Something went wrong";
                });
        }
    </script>

</body>

</html>