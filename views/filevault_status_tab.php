<div id="filevault-status-tab"></div>

<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/filevault_status/filevault_status" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/filevault_status/filevault_status_report" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-lock"></i> <span data-i18n="filevault_status.filevault_info"></span></h2>

<div class="row">
    <div class="col-md-12">
        <table id="filevault-status-table" class="table table-striped table-condensed" style="max-width: 600px;">
            <tbody></tbody>
        </table>
        <div id="crypto-users-section"></div>
    </div>
</div>

<script>
$(document).on('appReady', function(){
    
    // Do not claim from-tab until AJAX applies the final badge — prefetch may show on/off meanwhile.
    
	$.getJSON(appUrl + '/module/filevault_status/get_status_data/' + serialNumber, function(data){
        
        var tableBody = $('#filevault-status-table tbody');
        
        // Check if we have data
        if( data.length == 0 ){
            tableBody.html('<tr><td colspan="2"><h4><i class="fa fa-link"></i> '+i18n.t('filevault_status.no_data')+"</h4></td></tr>");
            $('#filevault-status-cnt').empty().hide()
                .removeClass('alert-success alert-warning alert-danger alert-info')
                .removeAttr('data-mr-badge-pending')
                .attr('data-mr-badge-from-tab', '1');
            return;
        }

        // Build rows in a detached tbody, then swap once to reduce reflow/repaint cost.
        var table = $('<tbody>');
        
        var skipThese = ['id','serial_number'];
        $.each(data, function(i,d){

            // Generate rows from data
            for (var prop in d){
                // Skip skipThese
                if(skipThese.indexOf(prop) == -1){
                    if (d[prop] == '' || d[prop] == null){
                        // Do nothing for empty values to blank them
                    } else if(prop.indexOf('bytes') > -1 || prop == "volume_size"){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').text(fileSize(d[prop], 2))
                        ));

                    } else if(prop == 'conversion_percent'){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').text(d[prop] + '%')
                        ));
                    } else if(prop == 'deferral_info'){
                        // Escape HTML and replace semicolons with line breaks
                        var escapedDeferralInfo = $('<div>').text(d[prop]).html().replace(/;/g, "<br>");
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html(escapedDeferralInfo)
                        ));

                    } else if(d[prop] == 'Converting'){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-warning">'+i18n.t('filevault_status.converting')+'</span>')
                        ));
                        // Short Show badge while converting
                        if (prop == 'filevault_status') {
                            $('#filevault-status-cnt')
                                .text('!')
                                .removeClass('alert-success alert-warning alert-danger alert-info')
                                .addClass('alert-warning')
                                .attr('data-mr-badge-from-tab', '1')
                                .css('display', '');
                        }
                    } else if(d[prop] == 'Complete'){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('filevault_status.complete')+'</span>')
                        ));

                    } else if(prop == 'filevault_status' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('on')+'</span>')
                        ));
                        // Show-menu badge matches tab label-success
                        $('#filevault-status-cnt')
                            .text(i18n.t('on'))
                            .removeClass('alert-success alert-warning alert-danger alert-info')
                            .addClass('alert-success')
                            .attr('data-mr-badge-from-tab', '1')
                            .css('display', '');
                    } else if(prop == 'filevault_status' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('off')+'</span>')
                        ));
                        $('#filevault-status-cnt')
                            .text(i18n.t('off'))
                            .removeClass('alert-success alert-warning alert-danger alert-info')
                            .addClass('alert-danger')
                            .attr('data-mr-badge-from-tab', '1')
                            .css('display', '');
                    }

                    else if(prop == 'auth_restart_support' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'auth_restart_support' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    }

                    else if(prop == 'fv_master_keychain' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'fv_master_keychain' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    }

                    else if(prop == 'has_institutional_recovery_key' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'has_institutional_recovery_key' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    }

                    else if(prop == 'has_personal_recovery_key' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'has_personal_recovery_key' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    }
                    
                    else if(prop == 'using_recovery_key' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'using_recovery_key' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    } 
                    
                    else if(prop == 'bootstraptoken_supported' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'bootstraptoken_supported' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    }

                    else if(prop == 'bootstraptoken_escrowed' && d[prop] == 1){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-success">'+i18n.t('yes')+'</span>')
                        ));
                    } else if(prop == 'bootstraptoken_escrowed' && d[prop] == 0){
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').html('<span class="label label-danger">'+i18n.t('no')+'</span>')
                        ));
                    }
                    
                    else if(prop == "crypto_users"){
                        
                        // Build out crypto_users table in separate section
                        var crypto_users_data;
                        try {
                            crypto_users_data = JSON.parse(d[prop]);
                        } catch(e) {
                            console.error('Invalid JSON in crypto_users:', e);
                            crypto_users_data = [];
                        }
                        
                        // Create crypto users table
                        var cryptoTable = $('<table>').addClass('table table-striped table-condensed').css('max-width', '600px');
                        var cryptoThead = $('<thead>').append(
                            $('<tr>').append(
                                $('<th>').text(i18n.t('username')),
                                $('<th>').text(i18n.t('filevault_status.user_guid')),
                                $('<th>').text(i18n.t('filevault_status.user_type'))
                            )
                        );
                        var cryptoTbody = $('<tbody>');
                        
                        // Add crypto users rows - validate data before display
                        $.each(crypto_users_data, function(i,d){
                            if (d && typeof d === 'object') {
                                cryptoTbody.append($('<tr>').append(
                                    $('<td>').text(d['user_name'] || ''),
                                    $('<td>').text(d['user_guid'] || ''),
                                    $('<td>').text(d['user_type'] || '')
                                ));
                            }
                        });
                        
                        cryptoTable.append(cryptoThead).append(cryptoTbody);
                        
                        // Add to crypto users section
                        $('#crypto-users-section').html(
                            $('<h4>').text(i18n.t('filevault_status.crypto_users'))
                        ).append(cryptoTable);

                    } else {
                        // Safely display other fields - use text() to prevent XSS
                        table.append($('<tr>').append(
                            $('<th>').text(i18n.t('filevault_status.'+prop)),
                            $('<td>').text(d[prop] || '')
                        ));
                    }
                }
            }
        });

        $('#filevault-status-table tbody').replaceWith(table);
	}).fail(function() {
        // Fail ≠ off: show ? so transient errors don't wipe a good prefetch.
        $('#filevault-status-table tbody').html(
            '<tr><td colspan="2">' + $('<div>').text(i18n.t('error.loading')).html() + '</td></tr>'
        );
        $('#filevault-status-cnt')
            .text('?')
            .removeClass('alert-success alert-warning alert-danger alert-info')
            .addClass('alert-warning')
            .removeAttr('data-mr-badge-pending data-mr-badge-from-tab')
            
            .css('display', '');
    });
});
</script>
