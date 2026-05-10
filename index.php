<?php
session_start();

// Only redirect if we're on index.php and already logged in
if (isset($_SESSION['username']) && basename($_SERVER['PHP_SELF']) == 'index.php') {
    header('Location: game.php');
    exit;
}

// Handle guest login
if (isset($_GET['guest'])) {
    $guestNumber = rand(1000, 9999);
    $_SESSION['username'] = "Guest_" . $guestNumber;
    $_SESSION['difficulty'] = $_GET['difficulty'] ?? 'medium';
    $_SESSION['game_mode'] = $_GET['game_mode'] ?? 'floating'; // Store game mode
    $_SESSION['guest'] = true;
    header('Location: game.php');
    exit;
}

// Create users.json if it doesn't exist
if (!file_exists('users.json')) {
    file_put_contents('users.json', '[]');
}

// Handle form submissions
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $difficulty = $_POST['difficulty'] ?? 'medium';
        $game_mode = $_POST['game_mode'] ?? 'floating'; // Get game mode
        
        // Validation
        if (empty($username) || empty($password)) {
            $error = "Username and password required";
        } elseif (strlen($username) < 3) {
            $error = "Username must be at least 3 characters";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match";
        } else {
            $users = json_decode(file_get_contents('users.json'), true) ?? [];
            
            // Check if username exists
            $usernameExists = false;
            foreach ($users as $user) {
                if (strtolower($user['username']) === strtolower($username)) {
                    $usernameExists = true;
                    break;
                }
            }
            
            if ($usernameExists) {
                $error = "Username already exists";
            } else {
                // Create new user
                $users[] = [
                    'username' => $username,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
                $_SESSION['username'] = $username;
                $_SESSION['difficulty'] = $difficulty;
                $_SESSION['game_mode'] = $game_mode; // Store game mode in session
                header('Location: game.php');
                exit;
            }
        }
    }
    elseif ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $difficulty = $_POST['difficulty'] ?? 'medium';
        $game_mode = $_POST['game_mode'] ?? 'floating'; // Get game mode
        
        $users = json_decode(file_get_contents('users.json'), true) ?? [];
        
        $userFound = false;
        foreach ($users as $user) {
            if (strtolower($user['username']) === strtolower($username) &&
                password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['difficulty'] = $difficulty;
                $_SESSION['game_mode'] = $game_mode; // Store game mode in session
                header('Location: game.php');
                exit;
            }
        }
        
        if (!$userFound) {
            $error = "Invalid username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heart Master 2025</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            text-align: center;
        }
        
        .login-container h1 {
            color: #ff6b6b;
            margin-bottom: 10px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        
        /* Auth Selection Styles */
        .auth-selection {
            text-align: center;
        }
        
        .auth-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin: 25px 0;
        }
        
        @media (min-width: 768px) {
            .auth-options {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }
        
        .auth-option {
            background: white;
            padding: 25px 20px;
            border-radius: 15px;
            border: 2px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        
        .auth-option:hover {
            transform: translateY(-5px);
            border-color: #ff6b6b;
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.2);
        }
        
        .auth-icon {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .auth-option h4 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .auth-option p {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        
        .auth-select-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .auth-select-btn:hover {
            background: #ff5252;
            transform: translateY(-2px);
        }
        
        /* Auth Section Styles */
        .auth-section {
            text-align: center;
            display: none;
        }
        
        .auth-form {
            max-width: 400px;
            margin: 0 auto;
        }
        
        .auth-form input {
            width: 100%;
            padding: 15px;
            margin: 8px 0;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .auth-form input:focus {
            outline: none;
            border-color: #ff6b6b;
            box-shadow: 0 0 10px rgba(255, 107, 107, 0.3);
        }
        
        /* Game Mode Selection Styles */
        .game-mode-section {
            margin: 20px 0;
            text-align: center;
        }

        .game-mode-section h4 {
            color: #333;
            margin-bottom: 15px;
        }

        .game-mode-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .game-mode-btn {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .game-mode-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .game-mode-btn.selected {
            border-color: #ff6b6b;
            background: linear-gradient(135deg, #fff5f5, #ffecec);
        }

        .game-mode-icon {
            font-size: 2em;
            margin-bottom: 8px;
        }

        .game-mode-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
            font-size: 0.9em;
        }

        .game-mode-desc {
            color: #666;
            font-size: 0.8em;
        }

        .game-mode-input {
            display: none;
        }
        
        /* Difficulty Selection Styles */
        .difficulty-section {
            margin: 20px 0;
            text-align: center;
        }
        
        .difficulty-section h4 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .difficulty-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .difficulty-btn {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            font-weight: bold;
        }
        
        .difficulty-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .difficulty-btn.selected {
            border-color: #ff6b6b;
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: white;
        }
        
        .difficulty-easy { border-left: 5px solid #4CAF50; }
        .difficulty-medium { border-left: 5px solid #ffa94d; }
        .difficulty-hard { border-left: 5px solid #ff6b6b; }
        .difficulty-expert { border-left: 5px solid #9c27b0; }
        
        .difficulty-input {
            display: none;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .auth-btn {
            flex: 2;
            padding: 18px;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: bold;
        }
        
        .auth-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.4);
        }
        
        .back-btn {
            flex: 1;
            background: #666;
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .back-btn:hover {
            background: #555;
        }
        
        .guest-confirm-btn {
            background: linear-gradient(135deg, #2196F3, #1976D2);
            width: 100%;
            text-align: center;
            display: block;
            padding: 18px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }
        
        .guest-confirm-btn:hover {
            box-shadow: 0 10px 20px rgba(33, 150, 243, 0.4);
            transform: translateY(-2px);
        }
        
        /* Guest Info Styles */
        .guest-info {
            padding: 20px 0;
        }
        
        .guest-info p {
            margin: 10px 0;
            color: #666;
        }
        
        .error {
            color: #ff4757;
            margin: 15px 0;
            padding: 15px;
            background: #ffe6e6;
            border-radius: 10px;
            border-left: 5px solid #ff4757;
        }
        
        .game-info {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            text-align: left;
        }
        
        .features {
            list-style: none;
            padding: 0;
        }
        
        .features li {
            padding: 8px 0;
            color: #666;
            display: flex;
            align-items: center;
        }
        
        .features li:before {
            content: "✅";
            margin-right: 10px;
        }
        
        #auth-selection {
            display: block;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>💖 HEART MASTER</h1>
        <p class="subtitle">Multi-Mode Challenge</p>
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- STEP 1: Choose Authentication Method -->
        <div id="auth-selection" class="auth-selection">
            <h3>🎮 How would you like to play?</h3>
            
            <div class="auth-options">
                <div class="auth-option" data-type="register">
                    <div class="auth-icon">✨</div>
                    <h4>Create New Account</h4>
                    <p>Save your progress and compete on leaderboards</p>
                    <button class="auth-select-btn">Create Account</button>
                </div>
                <div class="auth-option" data-type="login">
                    <div class="auth-icon">🔐</div>
                    <h4>Login</h4>
                    <p>Continue with your existing account</p>
                    <button class="auth-select-btn">Login</button>
                </div>
                <div class="auth-option" data-type="guest">
                    <div class="auth-icon">👤</div>
                    <h4>Quick Guest</h4>
                    <p>Play instantly without an account</p>
                    <button class="auth-select-btn">Play as Guest</button>
                </div>
            </div>
        </div>
        
        <!-- STEP 2: Registration Form -->
        <div id="register-section" class="auth-section">
            <h3>✨ Create Your Account</h3>
            <form method="POST" class="auth-form" id="registerForm">
                <input type="hidden" name="action" value="register">
                <input type="text" name="username" placeholder="🎯 Choose Username (min 3 characters)" required minlength="3">
                <input type="password" name="password" placeholder="🔒 Create Password" required>
                <input type="password" name="confirm_password" placeholder="🔒 Confirm Password" required>
                
                <!-- Game Mode Selection -->
                <div class="game-mode-section">
                    <h4>🎮 Select Game Mode</h4>
                    <div class="game-mode-options">
                        <button type="button" class="game-mode-btn game-mode-floating selected" data-mode="floating">
                            <div class="game-mode-icon">💖</div>
                            <div class="game-mode-title">Floating Hearts</div>
                            <div class="game-mode-desc">Classic counting</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-memory" data-mode="memory">
                            <div class="game-mode-icon">🧠</div>
                            <div class="game-mode-title">Memory Match</div>
                            <div class="game-mode-desc">Find pairs</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-speed" data-mode="speed">
                            <div class="game-mode-icon">⚡</div>
                            <div class="game-mode-title">Speed Count</div>
                            <div class="game-mode-desc">Quick counting</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-math" data-mode="math">
                            <div class="game-mode-icon">🔢</div>
                            <div class="game-mode-title">Mathematics</div>
                            <div class="game-mode-desc">Solve equations</div>
                        </button>
                    </div>
                    <input type="hidden" name="game_mode" class="game-mode-input" value="floating">
                </div>
                
                <!-- Difficulty Selection -->
                <div class="difficulty-section">
                    <h4>🎮 Select Difficulty</h4>
                    <div class="difficulty-options">
                        <button type="button" class="difficulty-btn difficulty-easy" data-difficulty="easy">
                            🌱 Easy<br><small>More time, fewer items</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-medium selected" data-difficulty="medium">
                            ⚡ Medium<br><small>Balanced challenge</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-hard" data-difficulty="hard">
                            🔥 Hard<br><small>Less time, more items</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-expert" data-difficulty="expert">
                            🚀 Expert<br><small>Maximum challenge</small>
                        </button>
                    </div>
                    <input type="hidden" name="difficulty" class="difficulty-input" value="medium">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="auth-btn">✨ Create Account & Play</button>
                    <button type="button" class="back-btn">← Back</button>
                </div>
            </form>
        </div>
        
        <!-- STEP 2: Login Form -->
        <div id="login-section" class="auth-section">
            <h3>🔐 Login to Your Account</h3>
            <form method="POST" class="auth-form">
                <input type="hidden" name="action" value="login">
                <input type="text" name="username" placeholder="🎯 Username" required>
                <input type="password" name="password" placeholder="🔒 Password" required>
                
                <!-- Game Mode Selection -->
                <div class="game-mode-section">
                    <h4>🎮 Select Game Mode</h4>
                    <div class="game-mode-options">
                        <button type="button" class="game-mode-btn game-mode-floating selected" data-mode="floating">
                            <div class="game-mode-icon">💖</div>
                            <div class="game-mode-title">Floating Hearts</div>
                            <div class="game-mode-desc">Classic counting</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-memory" data-mode="memory">
                            <div class="game-mode-icon">🧠</div>
                            <div class="game-mode-title">Memory Match</div>
                            <div class="game-mode-desc">Find pairs</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-speed" data-mode="speed">
                            <div class="game-mode-icon">⚡</div>
                            <div class="game-mode-title">Speed Count</div>
                            <div class="game-mode-desc">Quick counting</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-math" data-mode="math">
                            <div class="game-mode-icon">🔢</div>
                            <div class="game-mode-title">Mathematics</div>
                            <div class="game-mode-desc">Solve equations</div>
                        </button>
                    </div>
                    <input type="hidden" name="game_mode" class="game-mode-input" value="floating">
                </div>
                
                <!-- Difficulty Selection -->
                <div class="difficulty-section">
                    <h4>🎮 Select Difficulty</h4>
                    <div class="difficulty-options">
                        <button type="button" class="difficulty-btn difficulty-easy" data-difficulty="easy">
                            🌱 Easy<br><small>More time, fewer items</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-medium selected" data-difficulty="medium">
                            ⚡ Medium<br><small>Balanced challenge</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-hard" data-difficulty="hard">
                            🔥 Hard<br><small>Less time, more items</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-expert" data-difficulty="expert">
                            🚀 Expert<br><small>Maximum challenge</small>
                        </button>
                    </div>
                    <input type="hidden" name="difficulty" class="difficulty-input" value="medium">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="auth-btn">🚀 Login & Play</button>
                    <button type="button" class="back-btn">← Back</button>
                </div>
            </form>
        </div>
        
        <!-- STEP 2: Guest Confirmation -->
        <div id="guest-section" class="auth-section">
            <h3>👤 Quick Guest Play</h3>
            <div class="guest-info">
                <p>🎮 Play instantly without an account!</p>
                <p><small>Your scores will be saved for this session only</small></p>
                
                <!-- Game Mode Selection -->
                <div class="game-mode-section">
                    <h4>🎮 Select Game Mode</h4>
                    <div class="game-mode-options">
                        <button type="button" class="game-mode-btn game-mode-floating selected" data-mode="floating">
                            <div class="game-mode-icon">💖</div>
                            <div class="game-mode-title">Floating Hearts</div>
                            <div class="game-mode-desc">Classic counting</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-memory" data-mode="memory">
                            <div class="game-mode-icon">🧠</div>
                            <div class="game-mode-title">Memory Match</div>
                            <div class="game-mode-desc">Find pairs</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-speed" data-mode="speed">
                            <div class="game-mode-icon">⚡</div>
                            <div class="game-mode-title">Speed Count</div>
                            <div class="game-mode-desc">Quick counting</div>
                        </button>
                        <button type="button" class="game-mode-btn game-mode-math" data-mode="math">
                            <div class="game-mode-icon">🔢</div>
                            <div class="game-mode-title">Mathematics</div>
                            <div class="game-mode-desc">Solve equations</div>
                        </button>
                    </div>
                    <input type="hidden" name="game_mode" class="game-mode-input" value="floating">
                </div>
                
                <!-- Difficulty Selection -->
                <div class="difficulty-section">
                    <h4>🎮 Select Difficulty</h4>
                    <div class="difficulty-options">
                        <button type="button" class="difficulty-btn difficulty-easy" data-difficulty="easy">
                            🌱 Easy<br><small>More time, fewer items</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-medium selected" data-difficulty="medium">
                            ⚡ Medium<br><small>Balanced challenge</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-hard" data-difficulty="hard">
                            🔥 Hard<br><small>Less time, more items</small>
                        </button>
                        <button type="button" class="difficulty-btn difficulty-expert" data-difficulty="expert">
                            🚀 Expert<br><small>Maximum challenge</small>
                        </button>
                    </div>
                    <input type="hidden" name="difficulty" class="difficulty-input" value="medium">
                </div>
                
                <div class="form-actions">
                    <button id="guest-play-btn" class="auth-btn guest-confirm-btn">🎯 Start as Guest Player</button>
                    <button type="button" class="back-btn">← Back</button>
                </div>
            </div>
        </div>
        
        <!-- Game Features Info -->
        <div class="game-info">
            <h3>🌟 Game Features</h3>
            <ul class="features">
                <li>4 different game modes with unique challenges</li>
                <li>20 challenging levels with increasing difficulty</li>
                <li>Multiple difficulty settings</li>
                <li>Beat the timer for bonus points</li>
                <li>Compete for high scores on the leaderboard</li>
                <li>Beautiful animations and professional design</li>
            </ul>
        </div>
    </div>

    <script>
        class AuthManager {
            static init() {
                this.setupAuthSelection();
                this.setupDifficultySelection();
                this.setupGameModeSelection();
                this.setupGuestDifficulty();
                this.showAuthSelection();
            }

            static setupAuthSelection() {
                // Auth type selection
                document.querySelectorAll('.auth-option').forEach(option => {
                    option.addEventListener('click', (e) => {
                        const authType = e.currentTarget.dataset.type;
                        this.showAuthSection(authType);
                    });
                });

                // Back buttons
                document.querySelectorAll('.back-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        this.showAuthSelection();
                    });
                });
            }

            static showAuthSelection() {
                document.getElementById('auth-selection').style.display = 'block';
                document.querySelectorAll('.auth-section').forEach(section => {
                    section.style.display = 'none';
                });
            }

            static showAuthSection(authType) {
                document.getElementById('auth-selection').style.display = 'none';
                document.querySelectorAll('.auth-section').forEach(section => {
                    section.style.display = 'none';
                });
                document.getElementById(`${authType}-section`).style.display = 'block';
            }

            static setupDifficultySelection() {
                const difficultyBtns = document.querySelectorAll('.difficulty-btn');
                const difficultyInputs = document.querySelectorAll('.difficulty-input');
                
                difficultyBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const parent = this.closest('.difficulty-section');
                        
                        // Remove selected class from all buttons in same group
                        parent.querySelectorAll('.difficulty-btn').forEach(b => {
                            b.classList.remove('selected');
                        });
                        
                        // Add selected class to clicked button
                        this.classList.add('selected');
                        
                        // Update all hidden inputs
                        const difficulty = this.dataset.difficulty;
                        parent.querySelectorAll('.difficulty-input').forEach(input => {
                            input.value = difficulty;
                        });
                    });
                });
            }

            static setupGameModeSelection() {
                const gameModeBtns = document.querySelectorAll('.game-mode-btn');
                const gameModeInputs = document.querySelectorAll('.game-mode-input');

                gameModeBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const parent = this.closest('.game-mode-section');
                        
                        // Remove selected class from all buttons
                        parent.querySelectorAll('.game-mode-btn').forEach(b => {
                            b.classList.remove('selected');
                        });
                        
                        // Add selected class to clicked button
                        this.classList.add('selected');
                        
                        // Update hidden inputs
                        const gameMode = this.dataset.mode;
                        parent.querySelectorAll('.game-mode-input').forEach(input => {
                            input.value = gameMode;
                        });
                    });
                });
            }

            static setupGuestDifficulty() {
                document.getElementById('guest-play-btn').addEventListener('click', () => {
                    const difficultyInput = document.querySelector('#guest-section .difficulty-input');
                    const gameModeInput = document.querySelector('#guest-section .game-mode-input');
                    
                    const difficulty = difficultyInput ? difficultyInput.value : 'medium';
                    const gameMode = gameModeInput ? gameModeInput.value : 'floating';
                    
                    window.location.href = `?guest=true&difficulty=${difficulty}&game_mode=${gameMode}`;
                });
            }
        }

        // Client-side validation for registration
        document.getElementById('registerForm')?.addEventListener('submit', function(e) {
            const password = this.querySelector('input[name="password"]').value;
            const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            return true;
        });

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', () => {
            AuthManager.init();
        });
    </script>
</body>
</html>