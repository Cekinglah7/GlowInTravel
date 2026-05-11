<!DOCTYPE html>
<html>

<head>
    <title>Login Redirect</title>
</head>

<body>
    <script>
        window.backendUrl = "{{ config('app.backendUrl') }}";
    </script>
    <script>
        const query = new URLSearchParams(window.location.search);
        const token = query.get('token');

        if (!token) {
            window.location.href = '/login';
        }

        

        // Simpan token ke sessionStorage

        const cleanUrl = window.location.origin + window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);

        // Fetch user data dari API
        fetch(`${window.backendUrl}/api/me`, {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Token invalid atau expired');
                return res.json();
            })
            .then(user => {
                sessionStorage.setItem('token', token);
                sessionStorage.setItem('email', user.email);
                sessionStorage.setItem('name', user.name);
                sessionStorage.setItem('role', user.role);
                sessionStorage.setItem('user_id', user.user_id);
                sessionStorage.setItem('photo_profile', user.photo_profile);
                sessionStorage.setItem('isVerified', user.email_verified_at !== null);
                sessionStorage.setItem('user_data', JSON.stringify(user));

                // Redirect ke dashboard
                if (user.role === 'admin') {
                    window.location.href = '/admin/dashboard';
                } else if (user.role === 'owner') {
                    window.location.href = '/owner/dashboard';
                } else {
                    window.location.href = '/';
                }
            })
            .catch(err => {
                console.error(err);
                window.location.href = '/login';
            });
    </script>
</body>

</html>
