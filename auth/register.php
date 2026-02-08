<?php
// session_start();

include('../configs/database.php');
if(isset($_POST['register'])){
extract($_POST);
$user="SELECT * FROM users ";
$alluser=$conn->query($user);
$password=password_hash($password,PASSWORD_DEFAULT);
if($alluser->num_rows>0){

$sql="INSERT INTO users(username,email,password) VALUES('$username','$email','$password')";
$result=$conn->query($sql);
if($result){
$_SESSION['success']='Sucessfuly Register user';
header("Location: login.php");
}else{
    $_SESSION['error']='error already Access';
}
}else{
 
$sql="INSERT INTO users(username,email,password,role) VALUES('$username','$email','$password','admin')";
$result=$conn->query($sql);
if($result){
$_SESSION['success']='Sucessfuly Register user';
header("Location: login.php");
}else{
    $_SESSION['error']='error already Access';
}   
}}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cyber Awareness Hub | Login</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            'orbitron': ['Orbitron', 'sans-serif'],
            'mono': ['JetBrains Mono', 'monospace'],
          },
          colors: {
            'cyber-cyan': '#00f0ff',
            'cyber-blue': '#00d4ff',
            'cyber-dark': '#0f0c29',
            'cyber-darker': '#0a071f',
          }
        }
      }
    }
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700&family=JetBrains+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-black from-cyber-dark via-[#1a1245] to-cyber-darker text-gray-100 min-h-screen font-inter flex flex-col">

  <!-- Top Brand Bar -->
  <div class="w-full bg-black  backdrop-blur-md border-b border-cyber-cyan/20 py-3">
    <div class="container mx-auto px-6 text-center">
      <h1 class="text-3xl md:text-4xl font-orbitron font-bold tracking-wider text-cyber-cyan drop-shadow-[0_0_15px_rgba(0,240,255,0.7)]">
        CYBERSECURITY
      </h1>
    </div>
  </div>

  <!-- Main Login Section -->
  <div class="flex-grow   bg-black  flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">

      <!-- Card with glassmorphism -->
      <div class="bg-black/30 backdrop-blur-xl border border-cyber-cyan/30 rounded-2xl shadow-2xl shadow-cyber-cyan/10 overflow-hidden">

        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-900/70 to-cyan-900/70 px-8 py-6 text-center">
          <h2 class="text-2xl md:text-3xl font-orbitron font-semibold text-white tracking-wide">
            CYBER AWARENESS HUB
          </h2>
          <p class="text-cyan-300/80 mt-1 text-sm">
            Knowledge is your first line of defense
          </p>
        </div>

        <!-- Form Area -->
        <div class="p-8 md:p-10">

          <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-900/40 border-l-4 border-red-500 text-red-200 px-5 py-4 mb-6 rounded-lg">
              <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
          <?php endif; ?>

          <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-grey-900/40 border-l-4 border-green-500 text-green-200 px-5 py-4 mb-6 rounded-lg">
              <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
          <?php endif; ?>

          <form method="POST" action="register.php" class="space-y-6">


<!-- username -->


                     <div>
                      
              <label for="username" class="block text-cyber-cyan font-medium mb-2">
              Name
              </label>
              <input 
                type="text" 
                name="username" 
                required
                class="w-full px-5 py-3 bg-black/40 border border-cyber-cyan/40 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyber-cyan focus:ring-2 focus:ring-cyber-cyan/30 transition-all duration-300"
                placeholder="Enter Your Name"
              />
            </div>
            <!-- Email -->
            <div>
              <label for="email" class="block text-cyber-cyan font-medium mb-2">
                Email
              </label>
              <input 
                type="email" 
                name="email" 
                id="email" 
                required 
                autofocus
                class="w-full px-5 py-3 bg-black/40 border border-cyber-cyan/40 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyber-cyan focus:ring-2 focus:ring-cyber-cyan/30 transition-all duration-300"
                placeholder="you@domain.com"
              />
            </div>

            <!-- Password -->
            <div>
              <label for="password" class="block text-cyber-cyan font-medium mb-2">
                Password
              </label>
              <input 
                type="password" 
                name="password" 
                id="password" 
                required
                class="w-full px-5 py-3 bg-black/40 border border-cyber-cyan/40 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyber-cyan focus:ring-2 focus:ring-cyber-cyan/30 transition-all duration-300"
                placeholder="••••••••"
              />
            </div>
 

            <!-- Forgot Password -->
            <div class="text-right">
              <a href="forgot_password.php" class="text-cyber-cyan hover:text-cyan-300 transition-colors text-sm">
                Forgot password?
              </a>
            </div>

            <!-- Login Button -->
            <button 
              name="register" 
              type="submit"
              class="w-full py-3.5 bg-gradient-to-r from-cyber-cyan to-cyber-blue text-cyber-darker font-bold rounded-lg shadow-lg shadow-cyber-cyan/30 hover:shadow-cyber-cyan/50 hover:scale-[1.02] transition-all duration-300 uppercase tracking-wider"
            >
            Register
            </button>

          </form>

          <!-- Register Link -->
          <p class="text-center mt-8 text-gray-400">
           Already have an account?
            <a href="login.php" class="text-cyber-cyan hover:text-cyan-300 font-medium transition-colors">
              Register now
            </a>
          </p>

        </div>
      </div>

    </div>
  </div>

</body>
</html>
