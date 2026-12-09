{% extends "base.mvc.php" %}

{% block title %}Login{% endblock %}
 
{% block body %} 

<h1>Login</h1>

please enter your email and password to log in.

<form action="/login/check" method="post">
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Login</button>
</form>
    
{% if (!empty($error)) %}
    <div style="color: red;">{{ error }}</div>
{% endif %}

{% endblock %}