<form method="POST">
    @csrf

    <textarea id="excelData" name="excelData" class="form-control" rows="10"
        placeholder="Paste Excel data here..."></textarea>

    <button type="button" onclick="convertTable()" class="btn btn-primary mt-2">
        Convert to Table
    </button>
</form>
<div id="tablePreview" class="table-responsive mt-3"></div>
<script>
function convertTable() {

    let data = document.getElementById('excelData').value ;

    if (!data) return;

    let rows = data.split(/\r?\n/);

    let html = `
        <table class="table table-bordered table-striped" border="1">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>class standing</th>
                    <th>exam</th>
                    <th>performance</th>
                    <th>Present</th>
                    <th>Previous</th>
                    <th>Final Grade</th>
                </tr>
            </thead>
            <tbody>
    `;

    rows.forEach(row => {

        let columns = row.split('\t');

        // Remove empty columns caused by multiple tabs
        columns = columns.filter((value, index) =>
            value.trim() !== '' || index === 0
        );

        html += '<tr>';

        columns.forEach(value => {
            html += `<td>${escapeHTML(value.trim())}</td>`;
        });

        html += '</tr>';
    });

    html += '</tbody></table>';

    //document.getElementById('tablePreview').innerHTML = html;
    document.getElementById('tablePreview').innerHTML = data;
}


function escapeHTML(value) {
    return value.replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}
</script>