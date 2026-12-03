const authDialog = document.getElementById('auth-dialog');
const authFrame = document.getElementById('auth-frame');
const closeAuthDialog = authDialog.querySelector('.auth-dialog-close');

document.querySelectorAll('[data-auth-modal]').forEach((link) => {
    link.addEventListener('click', (event) => {
        event.preventDefault();
        authFrame.src = link.href;
        authDialog.showModal();
    });
});

closeAuthDialog.addEventListener('click', () => {
    authDialog.close();
});

authDialog.addEventListener('click', (event) => {
    if (event.target === authDialog) {
        authDialog.close();
    }
});

authDialog.addEventListener('close', () => {
    authFrame.src = 'about:blank';
});
