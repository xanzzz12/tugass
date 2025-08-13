<div class="col-sm-7">
    <div class="panel panel-primary">
        <div class="panel-heading">
        Lokasi Sekolah
        </div>
        <div class="panel-body">

        
        <div id="map" style="height: 500px;"></div>
        

        </div>
        </div>
</div>


<div class="col-sm-5">
    <div class="panel panel-primary">
        <div class="panel-heading">
        input Data
        </div>
        <div class="panel-body">


        <?php

        echo validation_errors('<div class="alert alert-danger alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>','</div>');
        //notifikasi pesan data berhasil di simpan
        
        if ($this->session->flashdata('pesan')){
            echo '<div class="alert alert-success alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>';
            echo $this->session->flashdata('pesan');
            echo '</div>';    
        }
        echo form_open('sekolah/input'); 
        
        ?>

             <div class="form-group">
                <label>Nama Sekolah</label>
                <input name="nama_sekolah" placeholder="Nama Sekolah" value="<?= set_value('nama_sekolah') ?>" class="form-control" />
             </div>

              <div class="form-group">
                <label>Alamat</label>
                <input name="alamat" placeholder="Alamat" value="<?= set_value('alamat') ?>" class="form-control" />
             </div>

             <div class="form-group">
                <label>Status</label>
                <select name="status_sekolah" class="form-control">
                    <option value="">--Pilih Status Sekolah--</option>
                    <option value="Negri">Negri</option>
                    <option value="Swasta">Swasta</option>
                </select>
             </div>

             <div class="form-group">
                <label>Kepala Sekolah</label>
                <input name="kepala_sekolah" placeholder="Kepala Sekolah" value="<?= set_value('kepala_sekolah') ?>" class="form-control" />
             </div>

             <div class="form-group">
                <label>Latitude</label>
                <input id="Latitude" name="latitude" placeholder="Latitude" value="<?= set_value('latitude') ?>" class="form-control" readonly />
             </div>

             <div class="form-group">
                <label>Longitude</label>
                <input id="Longitude" name="longitude" placeholder="Longitude" value="<?= set_value('longitude') ?>" class="form-control" readonly />
             </div>

             <div class="form-group">
                <label>Keterangan</label>
                <input name="ket" placeholder="Keterangan" value="<?= set_value('ket') ?>" class="form-control" />
             </div>

             <div class="form-group">
                <label></label>
                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                <button type="reset" class="btn btn-sm btn-success">Reset</button>
             </div>

             




        <?php echo form_close(); ?>


        </div>
        </div>
</div>


<script>
    // Koordinat target
    var curLocation = [0, 0];
    if (curLocation[0] == 0 && curLocation[1] == 0) {
        curLocation = [-3.792113, 102.265092]; // Koordinat Bengkulu
    }

    // Inisialisasi peta
    var mymap = L.map('map').setView([-3.792113, 102.265092], 13);
    
    // Tile layer menggunakan OpenStreetMap (karena script pertama pakai ini)
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(mymap);

    mymap.attributionControl.setPrefix(false);
    
    // Membuat marker yang bisa di-drag
    var marker = new L.marker(curLocation, {
        draggable: 'true'
    });

    // Event saat marker di-drag
    marker.on('dragend', function(event) {
        var position = marker.getLatLng();
        marker.setLatLng(position, {
            draggable: 'true'
        }).bindPopup(position.toString()).update();
        
        // Update nilai input latitude dan longitude
        if (typeof $("#Latitude") !== 'undefined' && typeof $("#Longitude") !== 'undefined') {
            $("#Latitude").val(position.lat);
            $("#Longitude").val(position.lng).keyup();
        }
        
        console.log("Koordinat baru: " + position.lat + ", " + position.lng);
    });

    // Event saat input latitude/longitude diubah
    if (typeof $("#Latitude") !== 'undefined' && typeof $("#Longitude") !== 'undefined') {
        $("#Latitude, #Longitude").change(function() {
            var lat = parseFloat($("#Latitude").val());
            var lng = parseFloat($("#Longitude").val());
            var position = [lat, lng];
            
            marker.setLatLng(position, {
                draggable: 'true'
            }).bindPopup(position.toString()).update();
            mymap.panTo(position);
        });
    }

    mymap.addLayer(marker);
</script>