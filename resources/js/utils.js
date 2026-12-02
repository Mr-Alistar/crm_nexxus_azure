export function validarEmail(email) {
    const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const emailLimpio = email.trim();

    if (emailLimpio === '') {
        return 'El campo email está vacío.';
    } 
    
    if (!regexEmail.test(emailLimpio)) { 
        return 'El formato del email no es válido.';
    } 
    
    if (emailLimpio.length > 255) {
        return 'El email es demasiado largo.';
    }

    return null; 
}

export function validarPassword(password) {
    const passLimpio = password.trim();

    if (passLimpio === '') {
        return 'El campo contraseña está vacío.';
    } 
    
    if (passLimpio.length < 8) {
        return 'La contraseña debe tener al menos 8 caracteres.';
    }

    return null; 
}