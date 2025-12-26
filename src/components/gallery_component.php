<form method='post'>
    <input type="submit" value="Zatwierdź zmiany"/>
    <table>
        <tr>
            <?php foreach($model['miniatures'] as $miniature) { ?>
                <th>
                    <a href="static/images/<?= $miniature['filename'] ?>">
                        <img src='static/miniatures/<?= $miniature['filename']; ?>'/>
                    </a>
                    <br/>
                    <b><?php echo $miniature['title'] . " - " . $miniature['author'] ?></b>
                    <br/>
                    <input type='checkbox' name='showed[<?= $miniature['_id'] ?>]' value='<?= $miniature['showed']; ?>' <?= $miniature['showed'] === 'on' ? 'checked' : '' ?> />
                </th>
            <?php } ?>
        </tr>
    </table>

</form>