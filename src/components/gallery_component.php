<table class="table table-borderless">
    <tr>
        <?php foreach($model['miniatures'] as $i => $miniature) { ?>
            <th class="text-center align-middle">
                <a href="static/images/<?= $miniature['filename'] ?>">
                    <img 
                    class="img-fluid img-rounded"
                    src='static/miniatures/<?= $miniature['filename']; ?>'
                    alt="Nie udało się wczytać pliku."
                    />
                </a>
                <br/>
                    <div class="card-title-container">
                        <h4 class="card-title">
                            <?= $miniature['title'] ?> - <?= $miniature['author'] ?>
                        </h4>
                    </div>
                <br/>
                <input class="form-check-input"
                    type='checkbox'
                    name='showed[<?= $miniature['_id'] ?>]'
                    value='<?= $miniature['showed'] === 'on' ? 'on' : 'off' ?>'
                    <?= $miniature['showed'] === 'on' ? 'checked' : '' ?>
                />
            </th>
        <?php } ?>
    </tr>
</table>