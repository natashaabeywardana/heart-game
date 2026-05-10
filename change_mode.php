<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Handle mode selection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_mode = $_POST['game_mode'] ?? 'floating';
    
    // Validate mode
    $valid_modes = ['floating', 'memory', 'speed', 'math'];
    if (in_array($new_mode, $valid_modes)) {
        $_SESSION['game_mode'] = $new_mode;
        header("Location: game.php");
        exit();
    }
}

$username = $_SESSION['username'];
$current_mode = $_SESSION['game_mode'] ?? 'floating';

// Map game modes to display names
$game_mode_names = [
    'floating' => 'Floating Hearts',
    'memory' => 'Memory Match', 
    'speed' => 'Speed Count',
    'math' => 'Mathematics'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Change Game Mode - Heart Master</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .mode-container {
            max-width: 900px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #ff6b6b;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .current-mode {
            background: #ff6b6b;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .mode-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 30px 0;
        }
        
        .mode-option {
            border: 3px solid #e0e0e0;
            border-radius: 15px;
            padding: 30px 20px;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
            text-align: center;
        }
        
        .mode-option:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .mode-option.selected {
            border-color: #ff6b6b;
            background: linear-gradient(135deg, #fff5f5, #ffecec);
            transform: translateY(-5px);
        }
        
        .mode-icon {
            font-size: 3em;
            margin-bottom: 15px;
        }
        
        .mode-title {
            font-weight: bold;
            color: #333;
            font-size: 1.3em;
            margin-bottom: 10px;
        }
        
        .mode-desc {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.95em;
        }
        
        .mode-features {
            text-align: left;
            margin-top: 15px;
        }
        
        .mode-features ul {
            list-style: none;
            padding: 0;
        }
        
        .mode-features li {
            padding: 5px 0;
            color: #666;
            font-size: 0.9em;
            display: flex;
            align-items: center;
        }
        
        .mode-features li:before {
            content: "✅";
            margin-right: 8px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            font-size: 1.1em;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #2196F3, #1976D2);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        input[type="radio"] {
            display: none;
        }
        
        .selection-info {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            color: #2d5016;
        }
    </style>
</head>
<body>
    <div class="mode-container">
        <div class="header">
            <h1>🎮 Change Game Mode</h1>
            <div class="user-info">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($username); ?>
                <span class="current-mode">Current: <?php echo $game_mode_names[$current_mode]; ?></span>
            </div>
            <p>Select your preferred game mode below</p>
        </div>
        
        <form method="POST" id="modeForm">
            <div class="mode-options">
                <!-- Floating Hearts Mode -->
                <label class="mode-option <?php echo $current_mode === 'floating' ? 'selected' : ''; ?>">
                    <input type="radio" name="game_mode" value="floating" <?php echo $current_mode === 'floating' ? 'checked' : ''; ?>>
                    <div class="mode-icon">💖</div>
                    <div class="mode-title">Floating Hearts</div>
                    <div class="mode-desc">Classic heart counting challenge</div>
                    <div class="mode-features">
                        <ul>
                            <li>Count floating hearts & carrots</li>
                            <li>Time-based scoring system</li>
                            <li>Progressive difficulty levels</li>
                            <li>Beautiful floating animations</li>
                        </ul>
                    </div>
                </label>
                
                <!-- Memory Match Mode -->
                <label class="mode-option <?php echo $current_mode === 'memory' ? 'selected' : ''; ?>">
                    <input type="radio" name="game_mode" value="memory" <?php echo $current_mode === 'memory' ? 'checked' : ''; ?>>
                    <div class="mode-icon">🧠</div>
                    <div class="mode-title">Memory Match</div>
                    <div class="mode-desc">Find matching heart pairs</div>
                    <div class="mode-features">
                        <ul>
                            <li>Card matching gameplay</li>
                            <li>Memory and concentration test</li>
                            <li>No time pressure</li>
                            <li>Strategic thinking required</li>
                        </ul>
                    </div>
                </label>
                
                <!-- Speed Count Mode -->
                <label class="mode-option <?php echo $current_mode === 'speed' ? 'selected' : ''; ?>">
                    <input type="radio" name="game_mode" value="speed" <?php echo $current_mode === 'speed' ? 'checked' : ''; ?>>
                    <div class="mode-icon">⚡</div>
                    <div class="mode-title">Speed Count</div>
                    <div class="mode-desc">Quick heart counting challenge</div>
                    <div class="mode-features">
                        <ul>
                            <li>Rapid heart display</li>
                            <li>Memory and speed test</li>
                            <li>High intensity gameplay</li>
                            <li>Quick reflexes needed</li>
                        </ul>
                    </div>
                </label>
                
                <!-- Mathematics Mode -->
                <label class="mode-option <?php echo $current_mode === 'math' ? 'selected' : ''; ?>">
                    <input type="radio" name="game_mode" value="math" <?php echo $current_mode === 'math' ? 'checked' : ''; ?>>
                    <div class="mode-icon">🔢</div>
                    <div class="mode-title">Mathematics</div>
                    <div class="mode-desc">Solve math equations</div>
                    <div class="mode-features">
                        <ul>
                            <li>Addition, subtraction, multiplication, division</li>
                            <li>Progressive difficulty levels</li>
                            <li>Mental math challenge</li>
                            <li>Quick calculation skills</li>
                        </ul>
                    </div>
                </label>
            </div>
            
            <div class="selection-info" id="selectionInfo">
                <i class="fas fa-info-circle"></i> 
                <span id="infoText">
                    <?php echo $current_mode === 'floating' ? 'Floating Hearts mode selected' : 'Select a game mode to continue'; ?>
                </span>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-play"></i> Start Game with Selected Mode
                </button>
                <a href="game.php" class="btn btn-warning">
                    <i class="fas fa-arrow-left"></i> Back to Game
                </a>
                <a href="logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </form>
    </div>

    <script>
        // Update selection UI
        const modeOptions = document.querySelectorAll('.mode-option');
        const infoText = document.getElementById('infoText');
        
        const modeDescriptions = {
            'floating': 'Floating Hearts: Count hearts among floating carrots with beautiful animations',
            'memory': 'Memory Match: Find matching heart pairs in this memory challenge',
            'speed': 'Speed Count: Count hearts quickly as they appear and disappear',
            'math': 'Mathematics: Solve math equations with addition, subtraction, multiplication, and division'
        };
        
        modeOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                modeOptions.forEach(opt => opt.classList.remove('selected'));
                
                // Add selected class to clicked option
                this.classList.add('selected');
                
                // Check the radio button
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                // Update info text
                const mode = radio.value;
                infoText.textContent = modeDescriptions[mode];
            });
        });
        
        // Auto-submit after selection (optional)
        modeOptions.forEach(option => {
            option.addEventListener('click', function() {
                setTimeout(() => {
                    document.getElementById('modeForm').submit();
                }, 500);
            });
        });
    </script>
</body>
</html>