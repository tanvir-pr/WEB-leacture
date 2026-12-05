<x-mainpage>
    <x-slot:title>Mainpage</x-slot:title>

    <section class="hero">
        <div class="content-inner hero-inner">
            <p class="hero-kicker">Web Programming II — Laravel Homework</p>
            <h1>Pizza Palace</h1>
            <p>
                Explore our MySQL pizza catalog — categories, pizzas, and orders —
                with secure login roles for visitors, registered users, and admins.
            </p>
            <div class="hero-actions">
                <a class="btn btn-amber" href="{{ route('database') }}">Browse Database</a>
                <a class="btn btn-ghost" href="{{ route('contact') }}">Contact Us</a>
            </div>
        </div>
    </section>

    <section class="cards">
        <div class="content-inner card-grid">
            <article class="card">
                <h2>Database</h2>
                <p>Three tables from the Pizza homework source: categories, pizzas, orders.</p>
            </article>
            <article class="card">
                <h2>Roles</h2>
                <p>Guest, registered visitor, and admin menus — as required by the task.</p>
            </article>
            <article class="card">
                <h2>Collaboration</h2>
                <p>Steps 1–4 by Tanvir; Contact, Messages, Graph, CRUD by partner.</p>
            </article>
        </div>
    </section>
</x-mainpage>
