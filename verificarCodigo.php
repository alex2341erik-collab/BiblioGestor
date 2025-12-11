<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Verificar Código - BiblioGestor</title>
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

    .code-input {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 25px;
    }

    .code-input input {
        width: 60px;
        height: 70px;
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        border: 2px solid #e0e7ff;
        border-radius: 10px;
        background: #f8faff;
        color: #1e3c72;
        transition: all 0.3s ease;
    }

    .code-input input:focus {
        outline: none;
        border-color: #4a6fa5;
        background: white;
        box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
        transform: scale(1.05);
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

    .timer {
        text-align: center;
        color: #666;
        margin: 15px 0;
        font-size: 14px;
    }

    .timer span {
        font-weight: bold;
        color: #e74c3c;
    }

    @media (max-width: 480px) {
        .container {
            padding: 40px 25px;
        }
        
        .code-input {
            gap: 8px;
        }
        
        .code-input input {
            width: 50px;
            height: 60px;
            font-size: 24px;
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
      <p>Verificar Código</p>
    </div>
    
    <div class="info-box">
      <i class="fas fa-shield-alt"></i> 
      Hemos enviado un código de 6 dígitos a tu correo electrónico. Ingrésalo a continuación.
    </div>
    
    <form action="ProcesarCodigo.php" method="POST" id="codeForm">
      <div class="code-input">
        <input type="text" name="code1" maxlength="1" pattern="[0-9]" required>
        <input type="text" name="code2" maxlength="1" pattern="[0-9]" required>
        <input type="text" name="code3" maxlength="1" pattern="[0-9]" required>
        <input type="text" name="code4" maxlength="1" pattern="[0-9]" required>
        <input type="text" name="code5" maxlength="1" pattern="[0-9]" required>
        <input type="text" name="code6" maxlength="1" pattern="[0-9]" required>
      </div>
      
      <input type="hidden" name="codigo" id="fullCode">
      
      <div class="timer" id="timer">
        El código expira en: <span id="countdown">15:00</span>
      </div>
      
      <button type="submit" class="btn-primary">
        <i class="fas fa-check-circle"></i> Verificar Código
      </button>
      
      <a href="recuperar_Contraseña.php" class="btn-secondary">
        <i class="fas fa-redo"></i> Reenviar código
      </a>
      
      <a href="index.html" class="btn-secondary">
        <i class="fas fa-times"></i> Cancelar
      </a>
    </form>
  </div>
  
  <script>
    // Auto-focus y movimiento entre inputs
    const inputs = document.querySelectorAll('.code-input input');
    const fullCodeInput = document.getElementById('fullCode');
    
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
            
            // Actualizar código completo
            const code = Array.from(inputs).map(i => i.value).join('');
            fullCodeInput.value = code;
        });
        
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
    
    // Timer de 15 minutos
    let timeLeft = 15 * 60; // 15 minutos en segundos
    const timerElement = document.getElementById('countdown');
    
    const timer = setInterval(() => {
        timeLeft--;
        
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        
        timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 0) {
            clearInterval(timer);
            timerElement.textContent = "00:00";
            timerElement.style.color = "#e74c3c";
            document.querySelector('.info-box').innerHTML = 
                '<i class="fas fa-exclamation-triangle"></i> El código ha expirado. Por favor solicita uno nuevo.';
            document.querySelector('.btn-primary').disabled = true;
        }
        
        // Cambiar color cuando quedan 5 minutos
        if (timeLeft <= 5 * 60) {
            timerElement.style.color = "#e74c3c";
        }
    }, 1000);
    
    // Validación del formulario
    document.getElementById('codeForm').addEventListener('submit', function(e) {
        const code = fullCodeInput.value;
        if (code.length !== 6) {
            e.preventDefault();
            alert('Por favor ingresa el código completo de 6 dígitos');
            inputs[0].focus();
            return false;
        }
        return true;
    });
  </script>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>