
<header class="admin-header">

    <div class="admin-brand">

        <div class="admin-brand-icon">B</div>

        <div>
            <h2>BraBunBon</h2>
            <p>Administration Panel</p>
        </div>

    </div>

    <div class="admin-user">

        <div class="admin-user-icon">
            {{ strtoupper(
                mb_substr(auth()->user()->name, 0, 1)
            ) }}
        </div>

        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <small>Administrator</small>
        </div>

    </div>

</header>
