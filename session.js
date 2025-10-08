document.addEventListener('DOMContentLoaded', function() {
  // Verificar si la sesión está activa consultando una API o endpoint
  fetch('check_session.php')
    .then(response => response.json())
    .then(data => {
      if (!data.isLoggedIn) {
        window.location.href = 'index.php';
      }
    })
    .catch(error => {
      console.error('Error al verificar sesión:', error);
      window.location.href = 'index.php';
    });

  // Temporizador de inactividad (5 minutos = 300000 ms)
  let inactivityTimeout;
  const inactivityLimit = 300000; // 5 minutos

  function resetInactivityTimer() {
    clearTimeout(inactivityTimeout);
    inactivityTimeout = setTimeout(() => {
      window.location.href = 'index.php';
    }, inactivityLimit);
  }

  // Reiniciar temporizador con eventos de usuario
  ['mousemove', 'keydown', 'click', 'scroll'].forEach(event => {
    document.addEventListener(event, resetInactivityTimer);
  });

  // Iniciar temporizador al cargar la página
  resetInactivityTimer();
});