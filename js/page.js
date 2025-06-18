$(document).ready(function(){


    /**
     * Ce programme nous permet de verifier l'authentification 
     */
     $("#btnAuthentification").click(function(event){
        
        event.preventDefault();
        var login = $("#login").val();
        var password = $("#password").val();
        var admin = 3;
        

        if(document.getElementById('connectionAdministrateur').checked == true){
            admin = 1;
        }else{
            admin = 0;
        }
        
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{authentificationVisiteur:1, login:login, password:password, admin:admin, },
            success:function(data){
                if(data.indexOf(".php")!= -1){
                    window.location.href=data;
                    
                   
                }else{
                    $("#alertauth").html(data);
                    
                }
                
            }
        })

        
    })


    /**
     * Ce programme nous permet de creer une nouvelle famille
     */
    $("#btn_creationFamille").click(function(event){
        event.preventDefault();
        var nomFamille = $("#nomFamille").val();
        var numeroFamille = $("#numeroFamille").val();
        var loginFamille=$("#loginFamille").val();
        var passwordFamille = $("#passwordFamille").val();
        var usersms = $("#usersms").val();
        var passwordsms = $("#passwordsms").val();

        $.ajax({
            url:"page.php",
            method:"POST",
            data:{creationFamille:1, usersms:usersms, passwordsms:passwordsms, nomFamille:nomFamille, numeroFamille:numeroFamille,loginFamille:loginFamille,passwordFamille:passwordFamille},
            success:function(data){
                $("#afficheAlert").html(data);
                listageFamille();
                listageFamille();

            }
        })
    })


    /**
     * Ce programme nous permet de renitialiser la creation d'une famille 
     */
    $("#renitialiserCreationFamille").click(function(event){
        event.preventDefault();

        $("#nomFamille").val("");
        $("#numeroFamille").val("");
        $("#loginFamille").val("");
        $("#passwordFamille").val("");

    })

    /**
     * Fonction qui me permet de lister toutes les familles existante 
     * pour l'ajouter au menu deroulant pour la creation d'un administrateur 
     */
    function listageFamille(){
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{listeFamille:1},
            success:function(data){
                $("#AffichelisteFamille").html(data);

            }
        })
    }
    listageFamille();
    

    /**
     * Ce programme permet de creer un administrateur dans la famille 
     * 
     */
    $("#btnCreationAdminitrateur").click(function(event){
        event.preventDefault();
        var nomAdmin = $("#nomAdmin").val();
        var prenomAdmin = $("#prenomAdmin").val();
        var idFamille = $("#AffichelisteFamille").val();
        var numeroAdmin = $("#numeroAdmin").val();
        var loginAdmin = $("#loginAdmin").val();
        var passwordAdmin = $("#passwordAdmin").val();
        
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{ajouterUnAdministrateur : 1, nomAdmin:nomAdmin, prenomAdmin:prenomAdmin, idFamille:idFamille, numeroAdmin:numeroAdmin, loginAdmin:loginAdmin, passwordAdmin:passwordAdmin},
            success:function(data){
                $("#afficheAlertadmin").html(data);
            }
        })
    })

    

    /**
     * Ce programme nous permet de renitialiser la creation d'un administrateur
     */

    $("#btnRenitialiserAdmin").click(function(event){
        event.preventDefault();
        $("#nomAdmin").val("");
        $("#prenomAdmin").val("");
        $("#numeroAdmin").val("");
        $("#loginAdmin").val("");
        $("#passwordAdmin").val("");
    })


    /**
     * Ce programme nous permet d'ajouter un nouveau membre a la base de donnee
     */

    $("#uploadForm").on('submit',(function(event) {
       
        event.preventDefault();
        $.ajax({
            url:"api_ajout_membre_deux_parent.php",
            method:"POST",
            
            contentType: false,
            cache: false,
            processData:false,
            data:new FormData(this),
            success:function(data){
                $("#alert_ajout").html(data);
            }
        });
    }));


    /**
     * ajouter les membre d ela premiere lignees
     */
    $("#uploadFormLgneUn").on('submit',(function(event) {
       
        event.preventDefault();
        $.ajax({
            url:"page.php",
            method:"POST",
            
            contentType: false,
            cache: false,
            processData:false,
            data:new FormData(this),
            success:function(data){
                $("#alert_ajout").html(data);
            }
        });
    }));


    /**
     * Ce programme nous permet de modifier un nouveau membre
     */

     $("body").delegate("#uploadFormUpdate", "submit", function(event){

        event.preventDefault();
        
        $.ajax({
            url:"api_update_membre.php",
            method:"POST",
            
            contentType: false,
            cache: false,
            processData:false,
            data:new FormData(this),
            success:function(data){
                $("#zoneDynamiqueModal").html(data);
            }
        });

    })




    /**
     * Ce programme nous permet d'enregistrer un nouveau membre a un seul parent
     */

     $("body").delegate("#uploadFormMemberUnparent", "submit", function(event){

        event.preventDefault();
       
        $.ajax({
            url:"api_ajout_membre_un_parent.php",
            method:"POST",
            
            contentType: false,
            cache: false,
            processData:false,
            data:new FormData(this),
            success:function(data){
                $("#alert_ajout").html(data);
            }
        });

    })

    /**
     * Fonction qui m'aide a recuperer uniquement les parents de la famille
     */

    function parentFamille(){
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{parentFamillialeUnique:1},
            success:function(data){
                $("#idparent").html(data);
            }
        })
    }
    parentFamille();


    

    
   




    /**
     * Ce programme nous permet d'ajouter un conjoint dans le systeme
     */

      $("#uploadFormConjoint").on('submit',(function(event) {
       
        event.preventDefault();
        $.ajax({
            url:"pageConjoint.php",
            method:"POST",
            
            contentType: false,
            cache: false,
            processData:false,
            data:new FormData(this),
            success:function(data){
                $("#alert_ajout").html(data);
            }
        });
    }));


    /**
     * Ce programme nous permet de modifier un ou une conjointe
     */

    $("body").delegate("#uploadFormConjointUpdate", "submit", function(event){
        event.preventDefault();
        $.ajax({
            url:"api_update_conjoint.php",
            method:"POST",
            
            contentType: false,
            cache: false,
            processData:false,
            data:new FormData(this),
            success:function(data){
                $("#zoneDynamiqueModal").html(data);
            }
        });
    })


    /**
     * Ce programme nous permet de lister les membre de la famille por les proposer comme epoux ou epouse au conjoint
     */
    function listageMenbreFamille(){
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{listeMembreFamille:1},
            success:function(data){
                $("#listeMembre").html(data);
            }
        })
    }
    listageMenbreFamille();


    /**
     * Cette fontion nous permet de de lister tous les Mere de la famille ainsi que tous les conjoints mere pour les ajouter a la liste deroulante des parents
     */
    function listeParentMere(){
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{listeMamanFamille:1},
            success:function(data){
                
                $("#nommere").html(data);

            }
        })
    }
    listeParentMere();


    /**
     * Cette fonction nous permet lister tous les  pere de la famille qui sont  dans la liste des conjoint comme dans la liste des membre
     */
     function listeParentPere(){
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{listePapaFamille:1},
            success:function(data){
                $("#nompere").html(data);

            }
        })
    }
    listeParentPere();


    /**
	 * ce programme permet de faire l'auto completion lors de la saisie du nom du depositaire d'argent
	 */
	$("#nom_membre").keyup(function(event){
		event.preventDefault();
		

		var valeursaisi = $("#nom_membre").val();
		$.ajax({
			url:"page.php",
			method:"POST",
			data:{recherche_automatique_nom_membre : 1, valeursaisi : valeursaisi},
			success:function(data){
				
					$("#resultat_recherche_automatique_nom_membre").show();
					$("#resultat_recherche_automatique_nom_membre").html(data);
				
			}
		})
	})

    /**
     * Ce programme nous permet simplement en ayant le nom et le pronom de rechercher tous les informations concernant la personne
     * et de le renvoyer au visiteur 
     */
    $("#rechercheInformation").click(function(event){
        event.preventDefault();
        var nomprenom = $("#nom_membre").val();
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{rechercheInformation:1,nomprenom:nomprenom },
            success:function(data){
                $("#resultatSearch").html(data);
            }
        })
    })

    /**
     * Ce programme permet d'afficher la genealogie de toutes la famille 
     */

    function genealogie(){
        
        $.ajax({
            url:"api_Genealogierecursif.php",
            method:"POST",
            data:{genealogieFamille:1},
            success:function(data){
                $("#genealogie").html(data);
            }
        })
    }
    genealogie();


    /**
     * Ce programme permet de s'authentifier pour modifier une personne 
     */

   
    $("body").delegate("#authentifierMembre","click", function(event){
        event.preventDefault();
        var codesecret = $("#codesecret").val();
        
        $.ajax({
            url:"page.php",
            method:"POST",
            data:{authentificationEdification:1,codesecret:codesecret},
            success:function(data){
                $("#zoneDynamiqueModal").html(data);
            }
        })
    })


    /**
     * cette fontion nous permet de tout lister tout en les membre dans un tableau
     */
    function listeMembrefamille(){
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{liste_famille:1},
            success:function(data){
                $("#tableMembre").html(data);
            }
        })
    }
    listeMembrefamille();


    


    
    /**
     * cette fontion me permet de gerer la pagination
     */
    pagination();
    function pagination(){
        var saisi = $("#namemember").val();

        $.ajax({
            url  : "api_liste_famille.php",
            method : "POST",
            data : {pagination : 1,saisi : saisi},
            success : function(data){
                $("#get_pagination").html(data);
            }
        })
    }

    /**
     * Ce programme nous permet de reagir au click sur une pagination
     */
     $("body").delegate("#pageNum", "click", function(event){
		event.preventDefault();
		var idPage = $(this).attr('page');
        var saisi = $("#namemember").val();
        
		$.ajax({
			url : "api_liste_famille.php",
			method : "POST",
			data : {pageClick : 1, page_id : idPage,saisi:saisi},
			success : function(data){
				$("#tableMembre").html(data);
                pagination();
			}
		}) 
	})


    /**
     * Ce programme nous permet de definir l'evenement qui se produira au clique sur une ligne du tableau
     */
    $("body").delegate("#ligneMembre","click",function(event){
        event.preventDefault();
        var codesecret  = $(this).attr('code');
        
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{clickLigneMembre : 1, codesecret:codesecret},
            success:function(data){
                
                $("#zonneChangeable").html(data);
                $("#popupOptionMembre").modal("show");

            }
        })
    })

    /**
     * ce programme nous permet de pouvoir supprimer un membre 
     */

    $("body").delegate("#suppressionMembre", "click", function(event){
        event.preventDefault();
        var codesecret = $(this).attr('code');
        var idPage =$(this).attr('numPage');
        var saisi = $("#namemember").val();
   
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{suppressionMembre : 1, codesecret:codesecret},
            success:function(data){
                

                
                $.ajax({
                    url : "api_liste_famille.php",
                    method : "POST",
                    data : {pageClick : 1, page_id : idPage,saisi:saisi},
                    success : function(data){
                        $("#tableMembre").html(data);
                    }
                }) 
                
                $("#afficheAlert").html(data);
               
                pagination();
                

            }
        })
    })


    /**
     * Ce programme nous permet de valider l'ajout d'un membre 
     */
     $("body").delegate("#ValiderEnregistrement", "click", function(event){
        event.preventDefault();
        var codesecret = $(this).attr('code');
        var idPage =$(this).attr('numPage');
        var saisi = $("#namemember").val();
      
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{ValiderEnregistrement : 1, codesecret:codesecret},
            success:function(data){
               

                
                $.ajax({
                    url : "api_liste_famille.php",
                    method : "POST",
                    data : {pageClick : 1, page_id : idPage, saisi:saisi},
                    success : function(data){
                        $("#tableMembre").html(data);
                    }
                }) 
                
                $("#afficheAlert").html(data);
               
                pagination();
                

            }
        })
    })


     /**
     * Ce programme nous permet de signaler un deces
     */
      $("body").delegate("#validerDeces", "click", function(event){
        event.preventDefault();
        var codesecret = $(this).attr('code');
        var idPage =$(this).attr('numPage');
        var saisi = $("#namemember").val();
        
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{validerDeces : 1, codesecret:codesecret},
            success:function(data){
                

                
                $.ajax({
                    url : "api_liste_famille.php",
                    method : "POST",
                    data : {pageClick : 1, page_id : idPage,saisi:saisi},
                    success : function(data){
                        $("#tableMembre").html(data);
                    }
                }) 
                
                $("#afficheAlert").html(data);
               
                pagination();
                

            }
        })
    })


     /**
     * Ce programme nous permet d'annuler un deces
     */
      $("body").delegate("#annulerDeces", "click", function(event){
        event.preventDefault();
        var codesecret = $(this).attr('code');
        var idPage =$(this).attr('numPage');
        var saisi = $("#namemember").val();
    
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{annulerDeces : 1, codesecret:codesecret},
            success:function(data){
                

                
                $.ajax({
                    url : "api_liste_famille.php",
                    method : "POST",
                    data : {pageClick : 1, page_id : idPage,saisi:saisi},
                    success : function(data){
                        $("#tableMembre").html(data);
                    }
                }) 
                
                $("#afficheAlert").html(data);
               
                pagination();
                

            }
        })
    })

    /**
     * Ce programme nous permet de rechercher rapidement dans la liste des  membres a afficher
     */

    $("#namemember").keyup(function(event){
        event.preventDefault();
        var saisi = $("#namemember").val();
        $.ajax({
            url:"api_liste_famille.php",
            method:"POST",
            data:{saisi:saisi, liste_famille:1},
            success:function(data){
                $("#tableMembre").html(data);

                // pour gerer la pagination
                $.ajax({
                    url  : "api_liste_famille.php",
                    method : "POST",
                    data : {pagination : 1,saisi:saisi},
                    success : function(data){
                        $("#get_pagination").html(data);
                    }
                })

                // fin

            }
        })
    })

    /**
     * Ce programme nous permet de difuser une information par sms
     */
    $("#envoieMsgdiffusion").click(function(event){
        var message = $("#messageDiffusion").val();
        event.preventDefault();
        $.ajax({
            url:"api_diffusion.php",
            method:"POST",
            data:{envoieMsgDiffusion:1,message:message },
            success:function(data){
                $("#alertDifusion").html(data);
            }
        })
    })


    /**
     * ce programme permet d'effacer la zone de saisi du message a diffuser
     */
    $("#annulerDiffusion").click(function(event){
        event.preventDefault();
        $("#messageDiffusion").val('');
        $.ajax({
            url:"api_diffusion.php",
            method:"POST",
            data:{annulationDiffusionMessage:1},
            success:function(data){
                
                $("#alertDifusion").html(data);
            }
        })

    })

})


function selctionNomMembre(val){

	$("#nom_membre").val(val);
	$("#resultat_recherche_automatique_nom_membre").hide();
}
