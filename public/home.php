<!DOCTYPE html>
<html>

<head>
    <title>Profile</title>
    <style>
        body {
            font-family: Arial;
            background: #fdfdfd;
            text-align: center;
            margin-top: 60px;
        }

        .card {
            width: 350px;
            margin: auto;
            padding: 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }

        button {
            padding: 10px 20px;
            background: #f00;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Your Profile</h2>
        <p id="username"></p>
        <p id="pid"></p>
        <button onclick="logout()">Logout</button>
    </div>
    <script>
        function loadProfile() {
            let token = localStorage.getItem("auth_token");
            fetch("../api/profile.php", {
                    headers: {
                        "Authorization": "Bearer " + token
                    }
                })
                .then(r => r.json())
                .then(res => {
                    console.log(res);
                    if (res.status !== "ok") {
                        window.location = "login.php";
                    } else {
                        document.getElementById("username").innerHTML = "Username: " + res.username;
                        document.getElementById("pid").innerHTML = "Profile ID: " + res.profile_id;
                    }
                });
        }

        function logout() {
            localStorage.removeItem("auth_token");
            window.location = "login.php";
        }
        loadProfile();
    </script>
</body>

</html>