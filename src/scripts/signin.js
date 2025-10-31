// Hàm đăng ký
function handleSignIn(event) {
    event.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    const users = JSON.parse(localStorage.getItem('users') || '[]');

    if (users.some(user => user.username === username)) {
        alert('Username already exists!');
        return false;
    }

    const newUser = {
        username: username,
        password: password,
        createdAt: new Date().toISOString()
    };

    users.push(newUser);
    localStorage.setItem('users', JSON.stringify(users));

    alert('Registration successful! Please login now.');

    // Chuyển sang trang đăng nhập (thay đổi đường dẫn nếu cần)
    window.location.href = 'login.html';
}




