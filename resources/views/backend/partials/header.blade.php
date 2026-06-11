<div class="header d-flex justify-content-between align-items-center px-5">

    <h2>
        Dashboard
    </h2>

    <div>

        Welcome

        <strong>
            {{ Auth::user()->name }}
        </strong>

        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
            width="40"
            class="rounded-circle ms-2">

    </div>

</div>
