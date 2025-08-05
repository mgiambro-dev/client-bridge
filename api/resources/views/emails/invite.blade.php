<h1>You're Invited!</h1>

<p>You have been invited to join the Freelancer Portal as a {{ $invitedUser->role }}.</p>

<p>Use the following credentials to log in:</p>
<ul>
    <li>Email: {{ $invitedUser->email }}</li>
    <li>Temporary Password: {{ $temporaryPassword }}</li>
</ul>

<p>Be sure to change your password after logging in.</p>
