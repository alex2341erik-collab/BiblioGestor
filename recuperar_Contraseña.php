<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recuperar Contraseña - BiblioGestor</title>
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .container {
        background: rgba(255, 255, 255, 0.95);
        width: 100%;
        max-width: 450px;
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .logo {
        text-align: center;
        margin-bottom: 30px;
    }

    .logo h1 {
        color: #1e3c72;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .logo p {
        color: #4a6fa5;
        font-size: 16px;
        opacity: 0.8;
    }

    .info-box {
        background: #f8faff;
        border-left: 4px solid #4a6fa5;
        padding: 15px;
        margin-bottom: 25px;
        border-radius: 8px;
        font-size: 14px;
        color: #666;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .form-group label {
        display: block;
        color: #1e3c72;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e7ff;
        border-radius: 10px;
        font-size: 16px;
        color: #333;
        background: #f8faff;
        transition: all 0.3s ease;
    }

    .form-group input:focus {
        outline: none;
        border-color: #4a6fa5;
        background: white;
        box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
    }

    .btn-primary {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        letter-spacing: 1px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3a62a8 0%, #2e4c82 100%);
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(42, 82, 152, 0.3);
    }

    .btn-secondary {
        display: block;
        width: 100%;
        padding: 14px;
        background: transparent;
        color: #4a6fa5;
        border: 2px solid #e0e7ff;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        margin-top: 15px;
    }

    .btn-secondary:hover {
        background: #f8faff;
        border-color: #4a6fa5;
    }

    @media (max-width: 480px) {
        .container {
            padding: 40px 25px;
        }
        
        .logo h1 {
            font-size: 28px;
        }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo">
      <h1>BiblioGestor</h1>
      <p>Recuperar Contraseña</p>
    </div>
    
    <div class="info-box">
      <i class="fas fa-info-circle"></i> 
      Te enviaremos un código de verificación a tu correo electrónico para restablecer tu contraseña.
    </div>
    
    <form action="recuper.php" method="POST">
      <div class="form-group">
        <label for="gmail">Correo Electrónico</label>
        <input type="email" id="gmail" name="gmail" required 
               placeholder="Ingresa tu correo registrado">
      </div>
      
      <button type="submit" class="btn-primary">
        <i class="fas fa-paper-plane"></i> Enviar Código de Verificación
      </button>
      
      <a href="index.html" class="btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
      </a>
    </form>
  </div>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>