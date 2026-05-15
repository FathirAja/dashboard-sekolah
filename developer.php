<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login/login.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Profil Developer</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f4f7f1;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .card {
      background: white;
      border-radius: 24px;
      box-shadow: 0 12px 40px rgba(74, 103, 65, 0.13);
      width: 100%;
      max-width: 520px;
      overflow: hidden;
    }

    .card-banner {
      height: 130px;
      background: linear-gradient(135deg, #a8c3a0, #4a6741);
      position: relative;
    }

    .card-avatar {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, #a8c3a0, #4a6741);
      border: 4px solid white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 38px;
      font-weight: 800;
      color: white;
      position: absolute;
      bottom: -50px;
      left: 50%;
      transform: translateX(-50%);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .card-body {
      padding: 65px 35px 35px;
      text-align: center;
    }

    .dev-name {
      font-size: 26px;
      font-weight: 700;
      color: #3f4d3a;
      margin-bottom: 6px;
    }

    .dev-role {
      font-size: 14px;
      color: #7a8b73;
      margin-bottom: 10px;
    }

    .dev-badge {
      display: inline-block;
      background: #eef5ea;
      color: #4a6741;
      font-size: 12px;
      font-weight: 600;
      padding: 4px 14px;
      border-radius: 20px;
      margin-bottom: 22px;
    }

    .dev-bio {
      font-size: 14px;
      color: #5a6e55;
      line-height: 1.7;
      margin-bottom: 25px;
      text-align: left;
      background: #f7faf5;
      border-left: 4px solid #a8c3a0;
      padding: 12px 16px;
      border-radius: 0 10px 10px 0;
    }

    .info-list {
      list-style: none;
      text-align: left;
      margin-bottom: 25px;
    }

    .info-list li {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 0;
      border-bottom: 1px solid #f0f5ee;
      font-size: 14px;
      color: #4e6148;
    }

    .info-list li:last-child { border-bottom: none; }

    .info-list .label {
      font-weight: 600;
      min-width: 90px;
      color: #7a8b73;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .tech-wrap {
      text-align: left;
      margin-bottom: 28px;
    }

    .tech-wrap p {
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #7a8b73;
      margin-bottom: 10px;
    }

    .tech-tag {
      display: inline-block;
      background: #eef5ea;
      color: #4a6741;
      border: 1px solid #c9ddc3;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      padding: 4px 12px;
      margin: 4px 4px 0 0;
    }

    .btn-back {
      display: block;
      text-align: center;
      text-decoration: none;
      padding: 12px;
      border-radius: 12px;
      background: linear-gradient(135deg, #a8c3a0, #4a6741);
      color: white;
      font-weight: 700;
      font-size: 14px;
      transition: 0.2s;
    }

    .btn-back:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }
  </style>
</head>
<body>

<div class="card">
  <div class="card-banner">
    <div class="card-avatar">F</div>
  </div>

  <div class="card-body">
    <div class="dev-name">Fathir Muhamad Ar Rahman</div>
    <div class="dev-role">Full Stack Developer</div>
    <div class="dev-badge">Developer</div>

    <div class="dev-bio">
      Pengembang aplikasi Sistem Informasi Data Sekolah ini. Bertanggung jawab atas seluruh arsitektur sistem, database, dan tampilan antarmuka.
    </div>

    <ul class="info-list">
      <li>
        <span class="label">Email</span>
        <span>fathirmar@gmail.com</span>
      </li>
      <li>
        <span class="label">GitHub</span>
        <span>github.com/FathirAja</span>
      </li>
      <li>
        <span class="label">Instagram</span>
        <span>@fathirm.a.r</span>
      </li>
    </ul>

    <div class="tech-wrap">
      <p>Teknologi</p>
      <span class="tech-tag">PHP</span>
      <span class="tech-tag">MySQL</span>
      <span class="tech-tag">HTML</span>
      <span class="tech-tag">CSS</span>
      <span class="tech-tag">JavaScript</span>
    </div>

    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
