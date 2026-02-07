<style>
    .login-admin form input,
    .login-admin form button {
        display: block;
        margin-bottom: 7px;
    }

    .login-admin form label {
        display: inline-block;
    }

    .login-admin {
        min-width: n100vh;
        display: flex;
        min-height: 100vh;
        justify-content: center;
        align-items: center;
    }

    h2.text-center {
        text-align: center;
    }
</style>
<h2 class="text-center">Login Admin</h2>

<div class="login-admin">
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="Nhập email" value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Mat khau">
        <label for=""><input type="checkbox" style="display:inline-block"></label>
        <button type="submit">Login</button>
    </form>
</div>