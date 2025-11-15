<?php
// Simple timer debug script
echo "<h2>Timer Debug Tool</h2>";

// Check if there's a quiz ID in the URL
$quizId = $_GET['quiz_id'] ?? 1;
$timeLimit = $_GET['time_limit'] ?? 600; // 10 minutes default

echo "<p><strong>Quiz ID:</strong> $quizId</p>";
echo "<p><strong>Time Limit:</strong> $timeLimit seconds</p>";

echo "<h3>Test Timer Persistence</h3>";
echo "<p>This will simulate the timer localStorage logic:</p>";

echo "<script>
// Simulate the timer logic
const quizId = $quizId;
const timeLimit = $timeLimit;

// Check for existing timer data
const savedTimer = localStorage.getItem('quiz_timer_' + quizId);
console.log('Checking for saved timer data...');

if (savedTimer) {
    try {
        const timerData = JSON.parse(savedTimer);
        console.log('Found saved timer data:', timerData);
        
        // Calculate elapsed time
        const now = Date.now();
        const elapsedSeconds = Math.floor((now - timerData.lastSaveTime) / 1000);
        const calculatedRemaining = Math.max(0, timerData.timeRemaining - elapsedSeconds);
        
        console.log('Current time:', new Date(now));
        console.log('Last save time:', new Date(timerData.lastSaveTime));
        console.log('Elapsed seconds:', elapsedSeconds);
        console.log('Saved time remaining:', timerData.timeRemaining);
        console.log('Calculated time remaining:', calculatedRemaining);
        
        document.write('<p><strong>Found saved timer:</strong></p>');
        document.write('<ul>');
        document.write('<li>Saved time remaining: ' + timerData.timeRemaining + ' seconds</li>');
        document.write('<li>Elapsed since last save: ' + elapsedSeconds + ' seconds</li>');
        document.write('<li>Calculated remaining: ' + calculatedRemaining + ' seconds</li>');
        document.write('<li>Minutes:Seconds: ' + Math.floor(calculatedRemaining/60) + ':' + (calculatedRemaining%60).toString().padStart(2,'0') + '</li>');
        document.write('</ul>');
        
    } catch (error) {
        console.error('Error parsing saved timer:', error);
        document.write('<p><strong>Error:</strong> ' + error.message + '</p>');
    }
} else {
    console.log('No saved timer found');
    document.write('<p><strong>No saved timer found</strong></p>');
}

// Test saving new timer data
function saveTestTimer() {
    const testData = {
        timeRemaining: 480, // 8 minutes
        lastSaveTime: Date.now(),
        quizId: quizId,
        timeLimit: timeLimit
    };
    localStorage.setItem('quiz_timer_' + quizId, JSON.stringify(testData));
    console.log('Test timer saved:', testData);
    document.write('<p><strong>Test timer saved with 8 minutes remaining</strong></p>');
}

function clearTestTimer() {
    localStorage.removeItem('quiz_timer_' + quizId);
    console.log('Test timer cleared');
    document.write('<p><strong>Test timer cleared</strong></p>');
}
</script>";

echo "<h3>Actions</h3>";
echo "<button onclick='saveTestTimer()'>Save Test Timer (8 minutes)</button> ";
echo "<button onclick='clearTestTimer()'>Clear Timer</button> ";
echo "<button onclick='location.reload()'>Refresh Page</button>";

echo "<h3>Debug Info</h3>";
echo "<p>Open browser console (F12) to see detailed logs</p>";
echo "<p>Current time: <span id='currentTime'></span></p>";

echo "<script>
document.getElementById('currentTime').textContent = new Date().toLocaleString();
</script>";
?>
