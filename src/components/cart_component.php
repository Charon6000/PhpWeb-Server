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
                    <input type='checkbox' name='delete[<?= $miniature['_id'] ?>]' value='<?= $miniature['showed']; ?>' <?= $miniature['showed'] === 'on' ? 'checked' : '' ?> />
                    <input type='number' name='count[<?= $miniature['_id'] ?>]' value='<?= $miniature['count']; ?>' />
                </th>
            <?php } ?>
        </tr>
    </table>

</form>