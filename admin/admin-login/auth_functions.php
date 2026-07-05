<?php
// Simulated user data (replace with database queries in a real application)
$users = [
    [
        'username' => 'admin',
        'password_hash' => '$2y$10$4d2Bm..D2VVt88ACyKPdGex3fLs9n2dPvB2HYUeegZ3P/NQbRnYSC', // Password is 'admin'
        'role' => 'admin'
    ],
    [
        'username' => 'user',
        'password_hash' => '$2y$10$An1CKa10vVHfvtfT4gUV9u5xO8E/JSUbjRe6rBvAVCG0FgtJ2i6am', // Password is 'user'
        'role' => 'user'
    ]
];

// Function to authenticate user
function authenticate($username, $password) {
    global $users;

    // Find user by username
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            // Verify password hash
            if (password_verify($password, $user['password_hash'])) {
                // Password is correct, return user data
                return $user;
            }
        }
    }

    // Username or password is incorrect
    return false;
}
?>
