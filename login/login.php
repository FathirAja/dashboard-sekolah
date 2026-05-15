<!DOCTYPE html>
<html>

<head>
  <title>Login Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f7f1;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-box {
      background: white;
      padding: 30px;
      width: 320px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    h2 {
      text-align: center;
      color: #4e6148;
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #dce8d3;
      border-radius: 8px;
      box-sizing: border-box;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #a8c3a0;
      border: none;
      color: white;
      border-radius: 8px;
      cursor: pointer;
    }

    button:hover {
      background: #92ab87;
    }
  </style>
</head>

<body>
  <div class="login-box">
    <h2>Login</h2>
    <form action="cek_login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Masuk</button>
    </form>
    <p style="text-align:center; margin-top:15px;">
      Belum punya akun?
      <a href="signup.php">Sign Up</a>
    </p>
  </div>
</body>

</html>