<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/datatables.min.css">
    <link rel="stylesheet" href="css/fontawesome.min.css">
    <link rel="stylesheet" href="css/all.min.css">
    <title>Document</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#"><i class="fa fa-user-secret"></i>Coding</a>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" href="#">Disabled</a>
                        </li>
                    </ul>
                </div>    
            </div>
        </nav>
    </header>
    <section class="container-fluid">
        <div class="row">
            <div class="col-lg-8 col-sm mb-5 mx-5">
                <h1 class="fs-4 text-center lead text-primary">CRUD AJAX</h1>
            </div>
        </div>
        <div class="dropdown-divider border-warning"></div>
        <div class="row">
            <div class="col-md-6">
                <h5 class="fs-bold mb-0">Listes des factures</h5>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary btn-sm me-3" data-toggle="modal" data-target="#createModal"><i class="fas fa-folder-plus"></i>Nouveau</button>
                    <a href="process.php?action=export" class="btn btn-success btn-sm" id="export"><i class="fa fa-table"></i>Exporter</a>
                </div>
            </div>
        </div>
        <div class="dropdown-divider border-warning"></div>
        <div class="row">
            <div class="table-responsive" id="orderTable">
                <h3>Chargement.....</h3>
            </div>
        </div>
    </section>

    <!-- Button trigger modal
    <button type="button" class="btn btn-primary" >
    Launch demo modal
    </button> -->

    <!-- Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Nouvelle facture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formOrder" name ="formorder">
                    <div class="form-floating mb-3">
                        <label for="customer">Nom du client</label>
                        <input type="text" class="form-control" id="customer" name="customer" > 
                    </div>
                    <div class="form-floating mb-3">
                        <label for="cashier">Nom du caissier</label>    
                        <input type="text" class="form-control" id="cashier" name="cashier" >
                    </div>
                    <div class="row g-2">
                        <div class=" col-md">
                            <div class="form-floating mb-3">
                                <label for="amount">Montant</label>
                                <input type="number" min="0" class="form-control" id="amount" name="amount" >  
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-floating mb-3">
                                <label for="receive">Montant Percu</label>
                                <input type="number" min="0" class="form-control" id="receive" name="receive">  
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-floating">
                                <label for="stat">Etat</label>
                                <select class="form-control" name="stat" id="stat">
                                    <option value="FACTUREE">FACTUREE</option>
                                    <option value="PAYEE">PAYEE</option>
                                    <option value="ANNULEE">ANNULEE</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" name="create" id="create">Ajouter <i class="fas fa-plus"></i></button>
            </div>
            </div>
        </div>
    </div>

    <!-- update modal -->
    <div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Modifier la facture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formupdateOrder">
                    <input type="hidden" name="id" id="bill_id">
                    <div class="form-floating mb-3">
                        <label for="customerupdate">Nom du client</label>
                        <input type="text" class="form-control" id="customerupdate" name="customerupdate">
                    </div>
                    <div class="form-floating mb-3">
                        <label for="cashierupdate">Nom du caissier</label>    
                        <input type="text" class="form-control" id="cashierupdate" name="cashierupdate">
                    </div>
                    <div class="row g-2">
                        <div class=" col-md">
                            <div class="form-floating mb-3">
                                <label for="amountupdate">Montant</label>
                                <input type="number" min="0" class="form-control" id="amountupdate" name="amountupdate">  
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-floating mb-3">
                                <label for="receiveupdate">Montant Percu</label>
                                <input type="number" min="0" class="form-control" id="receiveupdate" name="receiveupdate"> 
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-floating">
                                <label for="statupdate">Etat</label>
                                <select class="form-control" aria-label="statupdate" id="statupdate" name="statupdate">
                                    <option value="FACTUREE">FACTUREE</option>
                                    <option value="PAYEE">PAYEE</option>
                                    <option value="ANNULEE">ANNULEE</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-success" name="update" id="update">Modifier <i class="fas fa-sync"></i></button>
            </div>
            </div>
        </div>
    </div>
    <script src="js/jquery-3.6.0.min.js"></script>
    <!-- <script src="js/jquery.min.js"></script> -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/datatables.min.js"></script>
    <script src="js/sweetalert.min.js"></script>
    <script src="js/sweetalert2.all.min.js"></script>
    <script src="process.js"></script>
</body>
</html>