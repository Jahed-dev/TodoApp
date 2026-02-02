<?php 
     
include "include/header.php";

?>
<div class="col-lg-5 mx-auto mt-5">
    <div class="card">
        <div class="card-header">Todo</div>
        <div class="card-body">
          <form action="./controller/TodoStore.php"  method="get">
            <div class="form-gorup">
              <input type="text" placeholder="Todo Title" class="form-control" name="title">
            </div>
             <div class="form-gorup mt-3">
              <input type="text" placeholder="Enter Todo Description" class="form-control" name="description">
            </div>
             <div class="form-gorup mt-3">
                <label>Deadline :</label>
              <input type="date" class="form-control mt-2" name="deadline">
              <button class="btn btn-primary mt-3">Submit</button>
            </div>
          </form>
        </div>
    </div>
</div>


<?php 
include "include/footer.php";
?>



     


