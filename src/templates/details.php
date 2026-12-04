<main>
    <div class="trip-card">
        <div class="trip-header">
            <h1>Road trip en <?php getTitle() ?></h1>
            <div class="trip-meta">
                <span class="badge ete">Été</span>
                <span><i class="fa-solid fa-wallet"></i> Budget estimé : <strong><?php getBudget() ?></strong></span>
            </div>
        </div>

        <div class="section">
            <h2>Description</h2>
            <p class="description">
                <?php getDesc() ?>
            </p>
        </div>

        <div class="section">
            <h2>Étapes de l'itinéraire</h2>
            <ul class="steps-list">
                <li>
                    <span class="step-destination"><?php getDesti() ?></span>
                    <span class="step-duration"><i class="fa-regular fa-calendar"></i> 2 jours</span>
                </li>
                <li>
                    <span class="step-destination"><?php getDesti() ?></span>
                    <span class="step-duration"><i class="fa-regular fa-calendar"></i> 1 jour</span>
                </li>
                <li>
                    <span class="step-destination"><?php getDesti() ?></span>
                    <span class="step-duration"><i class="fa-regular fa-calendar"></i> 2 jours</span>
                </li>
                <li>
                    <span class="step-destination"><?php getDesti() ?></span>
                    <span class="step-duration"><i class="fa-regular fa-calendar"></i> 2 jours</span>
                </li>
            </ul>
        </div>

        <div class="actions">
            <a href="liste.html" class="btn btn-secondary">← Retour</a>
            <a href="form.html" class="btn btn-warning">Modifier</a>
            <a href="#" class="btn btn-danger"
                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce voyage ?')">Supprimer</a>
        </div>
    </div>
</main>