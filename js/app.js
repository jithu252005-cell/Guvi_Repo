$(document).ready(function() {
    const token = localStorage.getItem('token');
    if (token) {
        showProfile();
        loadProfile();
    }

    $('#register-form').on('submit', function(e) {
        e.preventDefault();
        const data = {
            username: $('#reg-username').val(),
            email: $('#reg-email').val(),
            password: $('#reg-password').val()
        };
        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            success: function(response) {
                alert(response.message);
                $('#register-form')[0].reset();
            },
            error: function(xhr) {
                alert(xhr.responseJSON.error);
            }
        });
    });

    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        const data = {
            username: $('#login-username').val(),
            password: $('#login-password').val()
        };
        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            success: function(response) {
                localStorage.setItem('token', response.token);
                showProfile();
                loadProfile();
            },
            error: function(xhr) {
                alert(xhr.responseJSON.error);
            }
        });
    });

    $('#profile-form').on('submit', function(e) {
        e.preventDefault();
        const data = {
            bio: $('#profile-bio').val(),
            email: $('#profile-email').val()
        };
        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function(response) {
                alert(response.message);
            },
            error: function(xhr) {
                alert(xhr.responseJSON.error);
            }
        });
    });

    $('#logout-btn').on('click', function() {
        $.ajax({
            url: 'php/logout.php',
            type: 'POST',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function(response) {
                localStorage.removeItem('token');
                showAuth();
                alert(response.message);
            },
            error: function(xhr) {
                alert(xhr.responseJSON.error);
            }
        });
    });

    function showProfile() {
        $('#auth-section').hide();
        $('#profile-section').show();
    }

    function showAuth() {
        $('#profile-section').hide();
        $('#auth-section').show();
    }

    function loadProfile() {
        $.ajax({
            url: 'php/profile.php',
            type: 'GET',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function(response) {
                $('#profile-bio').val(response.bio);
                $('#profile-email').val(response.email);
            },
            error: function(xhr) {
                alert(xhr.responseJSON.error);
            }
        });
    }
});