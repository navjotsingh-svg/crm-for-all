<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Girafe</title>

@vite(['resources/css/app.css','resources/js/app.js'])

<style>
body{
font-family: Arial, sans-serif;
margin:0;
background:#f7f8fc;
}

.navbar{
display:flex;
justify-content:space-between;
padding:20px 60px;
background:white;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo{
font-size:22px;
font-weight:bold;
color:#2b6cff;
}

.nav-links a{
margin-left:20px;
text-decoration:none;
color:#333;
font-weight:500;
}

.hero{
display:flex;
align-items:center;
justify-content:space-between;
padding:80px 60px;
}

.hero-text{
max-width:500px;
}

.hero-text h1{
font-size:40px;
margin-bottom:20px;
}

.hero-text p{
font-size:18px;
color:#666;
margin-bottom:30px;
}

.btn{
padding:12px 24px;
background:#2b6cff;
color:white;
border-radius:6px;
text-decoration:none;
margin-right:10px;
}

.features{
padding:80px 60px;
background:white;
text-align:center;
}

.features h2{
margin-bottom:40px;
}

.feature-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:30px;
}

.feature{
padding:30px;
background:#f9fafc;
border-radius:10px;
}

.pricing{
padding:80px 60px;
text-align:center;
}

.pricing-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
margin-top:40px;
}

.plan{
padding:40px;
background:white;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.footer{
text-align:center;
padding:40px;
background:#111;
color:white;
margin-top:50px;
}
</style>

</head>

<body>

<!-- Navbar -->

<div class="navbar">

<div class="logo">Girafe</div>

<div class="nav-links">

<a href="/">Home</a>

@auth
<a href="{{ url('/dashboard') }}">Dashboard</a>
@else
<a href="{{ route('login') }}">Login</a>

@if (Route::has('register'))
<a href="{{ route('register') }}">Register</a>
@endif

@endauth

</div>

</div>

<!-- Hero Section -->

<section class="hero">

<div class="hero-text">

<h1>Automate Your Business on WhatsApp</h1>

<p>
Build chatbots, send broadcasts, and manage customer conversations
with Girafe’s powerful WhatsApp automation platform.
</p>

<a href="{{ route('register') }}" class="btn">Start Free</a>

<a href="{{ route('login') }}" class="btn" style="background:#444;">Login</a>

</div>

<div>

<img src="https://cdn-icons-png.flaticon.com/512/5968/5968841.png" width="250">

</div>

</section>


<!-- Features -->

<section class="features">

<h2>Powerful Features</h2>

<div class="feature-grid">

<div class="feature">
<h3>Chatbot Builder</h3>
<p>Create automated WhatsApp conversations easily.</p>
</div>

<div class="feature">
<h3>Broadcast Campaigns</h3>
<p>Send messages to thousands of customers instantly.</p>
</div>

<div class="feature">
<h3>Shared Inbox</h3>
<p>Your team can manage all customer chats in one place.</p>
</div>

<div class="feature">
<h3>Analytics</h3>
<p>Track delivery, open rate, and engagement metrics.</p>
</div>

</div>

</section>


<!-- Pricing -->

<section class="pricing">

<h2>Simple Pricing</h2>

<div class="pricing-grid">

<div class="plan">

<h3>Starter</h3>
<h1>₹0</h1>
<p>Basic WhatsApp automation</p>

<a href="{{ route('register') }}" class="btn">Get Started</a>

</div>


<div class="plan">

<h3>Growth</h3>
<h1>₹999</h1>
<p>Chatbots + Broadcast Campaigns</p>

<a href="{{ route('register') }}" class="btn">Get Started</a>

</div>


<div class="plan">

<h3>Pro</h3>
<h1>₹2999</h1>
<p>Full automation + analytics</p>

<a href="{{ route('register') }}" class="btn">Get Started</a>

</div>

</div>

</section>


<!-- CTA -->

<section style="text-align:center;padding:80px 20px;">

<h2>Start Automating WhatsApp Today</h2>

<p>Create your free Girafe account in minutes.</p>

<a href="{{ route('register') }}" class="btn">Create Free Account</a>

</section>


<!-- Footer -->

<div class="footer">

<p>© {{ date('Y') }} Girafe - WhatsApp Automation Platform</p>

</div>

</body>
</html>