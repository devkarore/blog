<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Le blog de l'AVBN - Publication</title>
        <link href="style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <div class="container">
            <h1 class="text-center mb-3">Le super blog de l'AVBN !</h1>
            <p>Formulaire de publication</p>
            <form method="POST" action="/blog/post.php">
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <input type="text" class="form-control mb-2" name="title" placeholder="Titre">
                        <textarea class="form-control" name="content" placeholder="Contenu"></textarea>
                        <button type="submit" class="btn btn-primary">Publier</button>
                    </div>
                </div>
            </form>


        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>
