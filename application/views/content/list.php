<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
<link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">
<div class="container col-md-12" >
      <h3>BAST LIST</h3>
      <button type="button" class="btn btn-success" onclick="add()" >
        <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>ADD
      </button>
          <?php
            $a = $this->session->flashdata('status');
            if ($a=='A') {
              $data = $this->session->flashdata('type');
              if($data=="sukses")
              {
                ?>
                  <div class="alert alert-success">
                    <strong>NOTIF!</strong>
                     <?php echo $this->session->flashdata('notif'); ?>
                  </div>
                <?php
              }
              else {
                ?>
                  <div class="alert alert-danger">
                    <strong>ALERT!</strong>
                     <?php echo $this->session->flashdata('notif'); ?>
                  </div>
                <?php
              }
            }
          ?>
      <br>
      <br>
      <table id="table1" class="table table-hover table-bordered" >
          <thead class="thead-dark">
            <tr>
              <th>NO</th>
              <th>BAST NO</th>
              <th>VENDOR</th>
              <th>BAPUAT</th>
              <th>SCRIPT PERSO</th>
              <th>SCRIPT QC</th>
              <th>HAPUS</th>
            </tr>
          </thead>
          <tbody id="divWithData">

          </tbody>
          <tfoot>
            <tr>
              <th>NO</th>
              <th>BAST NO</th>
              <th>VENDOR</th>
              <th>BAPUAT</th>
              <th>SCRIPT PERSO</th>
              <th>SCRIPT QC</th>
              <th>HAPUS</th>
            </tr>
          </tfoot>
      </table>
    </div>

    <!-- JS link -->
    <script src="<?php echo base_url('assets/jquery/jquery-3.3.1.min.js');?>"></script>
    <script src="<?php echo base_url('assets/bootstrap/js/bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jquery.dataTables.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.buttons.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.html5.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.print.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.colVis.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jszip.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/pdfmake.js'); ?>"></script>


    <!-- JavaScript-->
    <script type="text/javascript">
      var save_method;
      var t;
      $(document).ready(function(){
        show_data();

        t = $('#table1').DataTable({
          dom: 'lBfrtip',
          buttons: [
              {
                extend: 'print',
                exportOptions: {columns: [0,1,2,3,4]}
              },
              {
                extend: 'excel',
                exportOptions: {columns: [0,1,2,3,4]}
              },
              'colvis'
            ],
          "columnDefs": [{
              "targets": [ 1, 2, 3],
              "orderable": false,
              "searchable": true
          }],
          "lengthMenu": [[10, 25, 100, -1], [10, 25, 100, "All"]],
          "displayLength": 10,
          "order": [[ 0, "desc" ]]
        });
      });

      function reloadtbl() {
        t.clear();
        show_data();
      }

      function show_data(){
        $.ajax({
               type  : 'ajax',
               url   : '<?php echo base_url('Home/GetBastData');?>',
               async : true,

               dataType : 'json',
               success : function(data){

                 if(data!='')
                 {
                  for(i=0; i<data.length; i++)
                  {
                    t.row.add([
                      data[i].no,
                      data[i].bast_no,
                      data[i].vendor,
                      data[i].bapuat,
                      "<a href='javascript:;' class='btn btn-primary glyphicon glyphicon-pencil sip_edit' data='"+data[i].bast_no+"'>PRINT SCRIPT PERSO</a>"
                      ,
                      "<a href='javascript:;' class='btn btn-info glyphicon glyphicon-search sip_hapus' data='"+data[i].bast_no+"'>PRINT SCRIPT QC</a>"
                      ,
                      "<a href='javascript:;' class='btn btn-danger glyphicon glyphicon-remove sip_delete' data='"+data[i].bast_no+"'>DELETE</a>"
                    ]);
                  }
                }
                else
                {
                   $('#table1').html('<h3>No Data</h3>');
                }
                   t.draw();
               }
           });
      }



      function add(){
        save_method = 'add';
        $('#FormAdd')[0].reset();
        $('#ModalAdd').modal({backdrop: "static"});
      }

      function save(){
        var url;
        var x = document.forms["FormAdd"]["bast_no"].value;
        var y = document.forms["FormAdd"]["path"].value;

        if(save_method == 'add'){
          url = '<?php echo base_url('Home/Uplot') ;?>';
        }else{
          url = '<?php echo base_url('Home/update') ;?>';
        }

        if (x == "")
        {
          alert("Kolom Bast_No harus diisi");
          return false;
        }
        else if(y=="")
        {
          alert("Kolom PATH harus diisi");
          return false;
        }

        var form = $('#FormAdd')[0]; // You need to use standard javascript object here
        var formData = new FormData(form);

        $.ajax({
          url: url,
          type: 'POST',
          data: formData,
          dataType: 'json',
          contentType: false,
          processData: false,
          success: function(data) {
            $('#ModalAdd').modal('hide');
            reloadtbl();
          },
          error: function(jqXHR, textStatus, errorThrown) {
            alert('Error processing data');
          }
        })
      }

      $('#divWithData').on('click','.sip_edit',function()
      {
          var id = $(this).attr('data');
          window.open("<?php echo base_url('Home/PrintPerso/') ;?>"+id, '_blank');
      })

      $('#divWithData').on('click','.sip_hapus',function()
      {
        var id = $(this).attr('data');
        window.open("<?php echo base_url('Home/PrintQc/') ;?>"+id, '_blank');
      })

      $('#divWithData').on('click','.sip_delete',function()
      {
        var id = $(this).attr('data');
        if(confirm('apakah anda yakin menghapus data ini?')){
          $.ajax({
            url: "<?php echo base_url('Home/deletebast/') ;?>"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data){
              reloadtbl();
            },
            error: function(jqXHR, textStatus, errorThrown){
                alert('Error Delete Data');
            }
          })
        }
      })

    </script>

    <!-- modal ADD -->
  <div class="modal fade" id="ModalAdd" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Add BAST</h4>
        </div>
        <div class="modal-body">
          <form id="FormAdd" method="POST" autocomplete="off" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="form-group">
                 <label for="bast_no">BAST No:</label>
                 <input type="text" name="bast_no" id="bast_no" class="form-control" placeholder="BAST NO" required>
              </div>
              <div class="form-group">
                 <label for="path">PATH:</label>
                 <input type="text" name="path" id="path" class="form-control" placeholder="PATH" required>
              </div>
              <div class="form-group">
                 <label for="type">TYPE:</label>
                 <select id="type" name="type">
                   <option value="">--Please choose an option--</option>
                   <option value="prs">SCRIPT PERSO</option>
                   <option value="qcs">SCRIPT QC</option>
                 </select>
               </div>
              <div class="form-group">
                <label for="upload1">Choose Script</label>
              <input type="file" class="form-control-file" id="berkas" name="berkas[]" multiple="multiple">
              </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" onclick="save()" class="btn btn-primary">SAVE</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </form>
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
