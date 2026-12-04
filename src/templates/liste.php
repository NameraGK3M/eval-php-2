<main>
    <h1>Tous les voyages</h1>

    <div class="grid">
        <!-- Voyage 1 -->
        <article class="card">
            <h2>Road trip en <?php getTitle() ?></h2>
            <div class="card-info">
                <span class="badge ete"><?php getSeason() ?></span>
                <span><i class="fa-solid fa-wallet"></i><?php getBudget() ?></span>
            </div>
            <p class="description">
                <?php getDesc() ?>
            </p>
            <div class="actions">
                <a href="details.html" class="btn btn-primary">Voir l'itinéraire</a>
            </div>
        </article>

        <!-- Voyage 2 -->
        <article class="card">
            <h2>Découverte du Japon traditionnel</h2>
            <div class="card-info">
                <span class="badge printemps"><?php getSeason() ?></span>
                <span><i class="fa-solid fa-wallet"></i><?php getBudget() ?></span>
            </div>
            <p class="description">
                <?php getDesc() ?>
            </p>
            <div class="actions">
                <a href="details.html" class="btn btn-primary">Voir l'itinéraire</a>
            </div>
        </article>

        <!-- Voyage 3 -->
        <article class="card">
            <h2>Escapade en Andalousie</h2>
            <div class="card-info">
                <span class="badge automne"><?php getSeason() ?></span>
                <span><i class="fa-solid fa-wallet"></i><?php getBudget() ?></span>
            </div>
            <p class="description">
                <?php getDesc() ?>
            </p>
            <div class="actions">
                <a href="details.html" class="btn btn-primary">Voir l'itinéraire</a>
            </div>
        </article>

        <!-- Voyage 4 -->
        <article class="card">
            <h2>Séjour en Laponie finlandaise</h2>
            <div class="card-info">
                <span class="badge hiver"><?php getSeason() ?></span>
                <span><i class="fa-solid fa-wallet"></i><?php getBudget() ?></span>
            </div>
            <p class="description">
                <?php getDesc() ?>
            </p>
            <div class="actions">
                <a href="details.html" class="btn btn-primary">Voir l'itinéraire</a>
            </div>
        </article>
    </div>
</main>