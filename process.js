$(function() {
    $('table').DataTable();

    // CREER FACTURE
    $('#create').on('click', function(e){
        let formOrder = $('#formOrder')
        if(formOrder[0].checkValidity()) {
            e.preventDefault();
            $.ajax({
                url: 'process.php',
                type: 'post',
                data: formOrder.serialize() + '&action=create',
                success: function(response) {
                    console.log(response);
                    var response = document.forms["formorder"]["customer", "cashier"].value;
                    var x = document.forms["formorder"]["amount", "receive"].value;
                    if (response == "" || x == "") {
                        Swal.fire({
                            title: 'Oups!!! Tous les champs sont obligatoires...',
                            icon: 'warning',
                            text: 'Veuillez remplir à nouveau!!!'
                        })
                        // alert("Tous les champs sont obligatoires");
                    }
                    else {
                        $('#createModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'La facture a été bien ajoutée',
                            text: 'Merci !!!'
                        })
                        formOrder[0].reset();
                        getBills()
                        // alert("La facture a été bien ajoutée");
                    }
                } 
            })
        }   
    })

    //RECUPERER FACTURE
    getBills();
    function getBills() {
        $.ajax({
            url: 'process.php',
            type: 'post',
            data: { action: 'fetch'},
            success: function(response) {
                //console.log(response);
                $('#orderTable').html(response);
                $('table').DataTable({
                    order: [0, 'desc']
                });
            }
        })
    }

    //info à modifier
    $('body').on('click', '.editBtn', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'process.php',
            type: 'post',
            data: {workingId: this.dataset.id},
            success: function(response) {
                console.log(response);
                let billInfo = JSON.parse(response);
                $('#bill_id').val(billInfo.id);
                $('#customerupdate').val(billInfo.customer);
                $('#cashierupdate').val(billInfo.cashier);
                $('#amountupdate').val(billInfo.amount);
                $('#receiveupdate').val(billInfo.received);
                let select = document.querySelector('#statupdate');
                let statOptions = Array.from(select.options);
                statOptions.forEach((o, i) => {
                    if(o.value == billInfo.stat) select.selectedIndex = i;
                })
            }
        })
    })

    // Modifier FACTURE
    $('#update').on('click', function(e){
        let formOrder = $('#formupdateOrder')
        if(formOrder[0].checkValidity()) {
            e.preventDefault();
            $.ajax({
                url: 'process.php',
                type: 'post',
                data: formOrder.serialize() + '&action=update',
                success: function(response) {
                    console.log(response);
                    $('#updateModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'La facture a été bien modifiée',
                    })
                    formOrder[0].reset();
                    getBills()
                }
            })
        }   
    })
    
    //info et détails sur une facture
    $('body').on('click', '.infoBtn', function(e){
        e.preventDefault();
        $.ajax({
            url: 'process.php',
            type: 'post',
            data: {informationId: this.dataset.id},
            success: function(response) {
                //console.log(response);
                let informations = JSON.parse(response);
                Swal.fire({
                    title: `<strong>Information de la facture N° ${informations.id}</strong>`,
                    icon: 'info',
                    html: 
                        `Nom du client: <b>${informations.customer}</b> <br>
                        Montant facture: <b>${informations.amount} Ar</b> <br>
                        Montant percu: <b>${informations.received} Ar</b> <br>
                        Montant rendu: <b>${informations.returned} Ar</b> <br>
                        Etat de la facture: <b>${informations.stat}</b> <br>
                        établie par: <b>${informations.cashier}</b> <br> `,
                    showCloseButton: true,
                    focusConfirm: false,
                    confirmButtonText: 
                        '<i class="fas fa-thumbs-up"></i> Super',
                    confirmButtonAriaLabel: 'Thumbs up, great!'

                })
            }
        })
    })

    //suppression
    $('body').on('click', '.deleteBtn', function(e){
        e.preventDefault();
        Swal.fire({
            title: "Vous allez supprimer la facture n°" + this.dataset.id,
            text: "cette action est irreversible!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Oui, supprimer!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'process.php',
                    type: 'post',
                    data: { deletionId: this.dataset.id },
                    success: function(response) {
                        if(response = 1) {
                            Swal.fire({
                                title: "Suppression!",
                                text: "La facture a été bien supprimée",
                                icon: "success"
                            })
                            getBills()
                        }
                    }
                })
            }
        })
    })
})

