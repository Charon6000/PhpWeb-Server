<form method='post'>
    <table class="table table-bordered table-striped">
        <tr class="row">
            <?php foreach($model['miniatures'] as $i => $miniature) { ?>
                <th class="thumbnail col-md-2.5">
                    <a href="static/images/<?= $miniature['filename'] ?>">
                        <img src='static/miniatures/<?= $miniature['filename']; ?>'/>
                    </a>
                    <br/>
                    <b><?php echo $miniature['title'] . " - " . $miniature['author'] ?></b>
                    <br/>
                    <input type='checkbox' name='delete[<?= $miniature['_id'] ?>]' value='<?= $miniature['showed']; ?>' <?= $miniature['showed'] === 'on' ? 'checked' : '' ?> />
                    <input type='number' name='count[<?= $miniature['_id'] ?>]' value='<?= $miniature['count']; ?>' />
                </th>
            <?php } ?>
        </tr>
    </table>
    <input type="submit" value="Zatwierdź zmiany"/>
</form>