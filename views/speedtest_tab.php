<div id="speedtest-tab"></div>
<h2><span data-i18n="speedtest.speedtest"></span></h2>
<div id="speedtest-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>

<script>
$(document).on('appReady', function(){
    const $speedtestMsg = $('#speedtest-msg');
    const $speedtestTab = $('#speedtest-tab');
    const $speedtestCnt = $('#speedtest-cnt');

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    $.getJSON(appUrl + '/module/speedtest/get_tab_data/' + serialNumber, function(data){
        if (!data?.length) {
            $speedtestMsg.text(i18n.t('no_data'));
            return;
        }

        $speedtestMsg.text('');

        const formatters = {
            dl_throughput: (val) => {
                const throughput = fileSize_bits(parseFloat(val), 2) + 'ps';
                const rndThroughput = fileSize_bits(parseFloat(val), 0) + '⬇︎';
                $speedtestCnt.text(throughput);
                return {
                    cell: `<span title="${escapeHtml(fileSize((parseFloat(val) / 8), 2) + 'ytes/s')}">${escapeHtml(throughput)}</span>`,
                    header: rndThroughput
                };
            },
            ul_throughput: (val) => {
                const throughput = fileSize_bits(parseFloat(val), 2) + 'ps';
                return {
                    cell: `<span title="${escapeHtml(fileSize((parseFloat(val) / 8), 2) + 'ytes/s')}">${escapeHtml(throughput)}</span>`,
                    header: fileSize_bits(parseFloat(val), 0) + '⬆︎'
                };
            },
            end_time: (val) => {
                const date = new Date(val * 1000);
                return {
                    cell: `<span title="${escapeHtml(moment(date).fromNow())}">${escapeHtml(moment(date).format('llll'))}</span>`,
                    header: moment(date).format('llll')
                };
            },
            lat: (val, d) => {
                const lat = String(val);
                const lon = String(d.lon);
                const href = 'https://www.google.com/maps/place/' +
                    encodeURIComponent(lat) + ',' + encodeURIComponent(lon);
                return {
                    cell: `<a href="${escapeHtml(href)}" target="_blank" rel="noopener noreferrer">${escapeHtml(lat)}, ${escapeHtml(lon)}</a>`,
                    header: ''
                };
            }
        };

        data.forEach(d => {
            let rows = '';
            let tableHeaderName = '';

            for (const [prop, value] of Object.entries(d)) {
                if ((!value && value !== 0) || prop === 'lon') continue;

                let cellContent = '';
                let headerContent = '';

                if (formatters[prop]) {
                    const formatted = formatters[prop](value, d);
                    cellContent = formatted.cell;
                    headerContent = formatted.header;
                } else if (prop === 'dl_bytes_transferred' || prop === 'ul_bytes_transferred') {
                    cellContent = escapeHtml(fileSize(parseFloat(value), 2));
                } else if (prop === 'latest' && (value == 1 || value === "1")) {
                    cellContent = escapeHtml(i18n.t('yes'));
                } else if (prop === 'ipv4ip' || prop === 'external_ip_isp') {
                    cellContent = escapeHtml(value);
                    headerContent = String(value);
                } else {
                    cellContent = escapeHtml(value);
                }

                if (cellContent) {
                    rows += `<tr><th>${escapeHtml(i18n.t('speedtest.' + prop))}</th><td>${cellContent}</td></tr>`;
                }
                if (headerContent) {
                    tableHeaderName += headerContent + ' - ';
                }
            }

            // Remove trailing separator
            tableHeaderName = tableHeaderName.replace(/ - $/, '');

            $speedtestTab.append(`
                <h4><i class="fa fa-industry"></i> ${escapeHtml(tableHeaderName)}</h4>
                <div style="max-width:600px;">
                    <table class="table table-striped table-condensed">
                        <tbody>${rows}</tbody>
                    </table>
                </div>
            `);
        });
    });
});

// Filesize formatter (uses 1000 as base)
function fileSize_bits(size, decimals){
    // Check if number
    if(!isNaN(parseFloat(size)) && isFinite(size)){
        if(size == 0){ return '0 B'}
        if(decimals == undefined){decimals = 0};
        var i = Math.floor( Math.log(size) / Math.log(1000) );
        return ( size / Math.pow(1000, i) ).toFixed(decimals) * 1 + ' ' + ['', 'K', 'M', 'G', 'T', 'P', 'E'][i] + 'b';
    }
}
</script>
