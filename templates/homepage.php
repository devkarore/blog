<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Le blog de l'AVBN</title>
        <link href="style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <div class="container">
            <h1 class="text-center mb-3">Le super blog de l'AVBN !</h1>
            <div class="d-flex justify-content-between">
                <span>Derniers billets du blog :</span>
                <a href="/blog/post.php" class="btn btn-primary">
                    Nouvelle publication
                </a>
            </div>            

            <?php
            $posts = getPosts();
            foreach ($posts as $post) {
            ?>
                <div class="news">
                    <h3>
                        <?= $post['title']; ?>
                        <em>le <?= $post['french_creation_date']; ?></em>
                    </h3>
                    <p>
                        <?= nl2br($post['content']); ?>
                        <br />
                        <em><a href="#">Commentaires</a></em>
                    </p>
                    <table class="table table-striped">
                        <thead>
                            <th>Auteur</th>
                            <th>Commentaire</th>
                            <th>Date</th>
                        </thead>
                        <tbody>
                        <?php
                        $commentaires = getCommentsPost($post['id']);
                        foreach($commentaires as $commentaire) {
                        ?>
                            <tr>
                                <td><?= $commentaire['author'] ?></td>
                                <td><?= $commentaire['comment'] ?></td>
                                <td><?= $commentaire['french_comment_date'] ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
                    <form action="/blog/" method="POST" class="d-flex align-items-center">
                        <input type="hidden" name="id_post" value="<?= $post['id'] ?>">
                        <textarea name="comment" placeholder="Votre commentaire" class="form-control"></textarea>
                        <button type="submit" class="btn btn-primary mx-2">Poster</button>
                    </form>
                </div>
            <?php
            }
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>
