<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Contraseña - BiblioGestor</title>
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
        margin-bottom: 40px;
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
        border-left: 4px solid #27ae60;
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

    .password-container {
        position: relative;
    }

    .password-input {
        width: 100%;
        padding: 15px 20px;
        padding-right: 50px;
        border: 2px solid #e0e7ff;
        border-radius: 10px;
        font-size: 16px;
        color: #333;
        background: #f8faff;
        transition: all 0.3s ease;
    }

    .password-input:focus {
        outline: none;
        border-color: #4a6fa5;
        background: white;
        box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #4a6fa5;
        cursor: pointer;
        font-size: 18px;
    }

    .password-strength {
        margin-top: 10px;
    }

    .strength-meter {
        display: flex;
        gap: 5px;
        margin-top: 5px;
    }

    .strength-segment {
        flex: 1;
        height: 4px;
        background: #e0e7ff;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .strength-text {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }

    .requirements {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }

    .requirements ul {
        padding-left: 20px;
        margin-top: 5px;
    }

    .requirements li {
        margin-bottom: 3px;
        transition: color 0.3s ease;
    }

    .requirements li.valid {
        color: #27ae60;
    }

    .requirements li.valid::before {
        content: "✓ ";
    }

    .btn-primary {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #27ae60 0%, #219653 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        letter-spacing: 1px;
        margin-top: 10px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(46, 204, 113, 0.3);
    }

    .btn-primary:disabled {
        background: #95a5a6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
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
      <p>Crear Nueva Contraseña</p>
    </div>
    
    <div class="info-box">
      <i class="fas fa-lock"></i> 
      Crea una nueva contraseña segura para tu cuenta. Asegúrate de que sea diferente a las anteriores.
    </div>
    
    <form action="NuevaContraseña.php" method="POST" id="passwordForm">
      <div class="form-group">
        <label for="nueva_clave">Nueva Contraseña</label>
        <div class="password-container">
          <input type="password" id="nueva_clave" name="nueva_clave" required 
                 class="password-input" placeholder="Mínimo 6 caracteres"
                 minlength="6">
          <button type="button" class="toggle-password" id="togglePassword1">
            <i class="fas fa-eye"></i>
          </button>
        </div>
        
        <div class="password-strength">
          <div class="strength-meter" id="strengthMeter">
            <div class="strength-segment" id="segment1"></div>
            <div class="strength-segment" id="segment2"></div>
            <div class="strength-segment" id="segment3"></div>
            <div class="strength-segment" id="segment4"></div>
          </div>
          <div class="strength-text" id="strengthText">Fuerza de la contraseña: Muy débil</div>
        </div>
        
        <div class="requirements" id="passwordRequirements">
          <ul>
            <li id="reqLength">Mínimo 6 caracteres</li>
            <li id="reqUppercase">Al menos una mayúscula</li>
            <li id="reqNumber">Al menos un número</li>
            <li id="reqSpecial">Carácter especial (opcional)</li>
          </ul>
        </div>
      </div>
      
      <div class="form-group">
        <label for="confirmar_clave">Confirmar Contraseña</label>
        <div class="password-container">
          <input type="password" id="confirmar_clave" name="confirmar_clave" required 
                 class="password-input" placeholder="Repite la nueva contraseña">
          <button type="button" class="toggle-password" id="togglePassword2">
            <i class="fas fa-eye"></i>
          </button>
        </div>
        <div class="requirements" id="matchText">Las contraseñas deben coincidir</div>
      </div>
      
      <button type="submit" class="btn-primary" id="submitBtn" disabled>
        <i class="fas fa-key"></i> Cambiar Contraseña
      </button>
      
      <a href="index.html" class="btn-secondary">
        <i class="fas fa-times"></i> Cancelar
      </a>
    </form>
  </div>
  
  <script>
    // Toggle para mostrar/ocultar contraseña
    const togglePassword1 = document.getElementById('togglePassword1');
    const togglePassword2 = document.getElementById('togglePassword2');
    const passwordInput1 = document.getElementById('nueva_clave');
    const passwordInput2 = document.getElementById('confirmar_clave');
    const submitBtn = document.getElementById('submitBtn');
    const matchText = document.getElementById('matchText');
    
    togglePassword1.addEventListener('click', function() {
        const type = passwordInput1.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput1.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    togglePassword2.addEventListener('click', function() {
        const type = passwordInput2.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput2.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Validación de fuerza de contraseña
    const strengthSegments = [
        document.getElementById('segment1'),
        document.getElementById('segment2'),
        document.getElementById('segment3'),
        document.getElementById('segment4')
    ];
    const strengthText = document.getElementById('strengthText');
    const requirements = {
        length: document.getElementById('reqLength'),
        uppercase: document.getElementById('reqUppercase'),
        number: document.getElementById('reqNumber'),
        special: document.getElementById('reqSpecial')
    };
    
    function checkPasswordStrength(password) {
        let score = 0;
        const checks = {
            length: password.length >= 6,
            uppercase: /[A-Z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[^A-Za-z0-9]/.test(password)
        };
        
        // Actualizar requerimientos visualmente
        Object.keys(checks).forEach(key => {
            if (checks[key]) {
                requirements[key].classList.add('valid');
                score++;
            } else {
                requirements[key].classList.remove('valid');
            }
        });
        
        // Calcular fuerza
        let strength = 'Muy débil';
        let color = '#e74c3c';
        let filledSegments = 1;
        
        if (score >= 4) {
            strength = 'Muy fuerte';
            color = '#27ae60';
            filledSegments = 4;
        } else if (score >= 3) {
            strength = 'Fuerte';
            color = '#2ecc71';
            filledSegments = 3;
        } else if (score >= 2) {
            strength = 'Moderada';
            color = '#f39c12';
            filledSegments = 2;
        } else if (score >= 1) {
            strength = 'Débil';
            color = '#e67e22';
            filledSegments = 1;
        }
        
        // Actualizar visual de fuerza
        strengthSegments.forEach((segment, index) => {
            segment.style.background = index < filledSegments ? color : '#e0e7ff';
        });
        
        strengthText.textContent = `Fuerza de la contraseña: ${strength}`;
        strengthText.style.color = color;
        
        return score >= 2; // Requerir al menos moderada
    }
    
    function checkPasswordMatch() {
        const password1 = passwordInput1.value;
        const password2 = passwordInput2.value;
        const isValid = password1 === password2 && password1.length >= 6;
        
        if (password2) {
            if (isValid) {
                matchText.textContent = "✓ Las contraseñas coinciden";
                matchText.style.color = "#27ae60";
                matchText.classList.add('valid');
            } else {
                matchText.textContent = "✗ Las contraseñas no coinciden";
                matchText.style.color = "#e74c3c";
                matchText.classList.remove('valid');
            }
        } else {
            matchText.textContent = "Las contraseñas deben coincidir";
            matchText.style.color = "#666";
            matchText.classList.remove('valid');
        }
        
        return isValid;
    }
    
    function updateSubmitButton() {
        const isStrongEnough = checkPasswordStrength(passwordInput1.value);
        const isMatching = checkPasswordMatch();
        const isValid = isStrongEnough && isMatching;
        
        submitBtn.disabled = !isValid;
    }
    
    passwordInput1.addEventListener('input', updateSubmitButton);
    passwordInput2.addEventListener('input', updateSubmitButton);
    
    // Validación del formulario
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        if (!checkPasswordMatch()) {
            e.preventDefault();
            alert('Las contraseñas no coinciden');
            passwordInput2.focus();
            return false;
        }
        
        if (passwordInput1.value.length < 6) {
            e.preventDefault();
            alert('La contraseña debe tener al menos 6 caracteres');
            passwordInput1.focus();
            return false;
        }
        
        return true;
    });
  </script>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>