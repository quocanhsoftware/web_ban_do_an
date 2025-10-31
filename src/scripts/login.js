function handleLogin(event) {
    event.preventDefault();
    
    const username = document.getElementById('loginUsername').value;
    const password = document.getElementById('loginPassword').value;
    const rememberMe = document.getElementById('login-check').checked;

    // Lấy danh sách users từ localStorage
    const users = JSON.parse(localStorage.getItem('users')) || [];

    // Kiểm tra thông tin đăng nhập
    const user = users.find(u => u.username === username && u.password === password);

    if (user) {
        // Lưu trạng thái đăng nhập
        if (rememberMe) {
            localStorage.setItem('currentUser', JSON.stringify({
                username: username,
                isLoggedIn: true
            }));
        } else {
            sessionStorage.setItem('currentUser', JSON.stringify({
                username: username,
                isLoggedIn: true
            }));
        }

        // Chuyển hướng đến trang chủ
        window.location.href = 'Home.php';
        return true;
        } else {
        alert('Tên đăng nhập hoặc mật khẩu không đúng!');
        return false;
    }
}

// Kiểm tra trạng thái đăng nhập khi tải trang
window.onload = function() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser')) || 
                       JSON.parse(sessionStorage.getItem('currentUser'));
    
    if (currentUser && currentUser.isLoggedIn) {
        window.location.href = 'Home.php';
    }
}