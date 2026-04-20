const dom = document;

const Stages = Object.freeze({
    INIT: 0,
    UPLOAD: 1,
    CREATE: 2,
    DONE: 3
});

let stage = Stages.INIT;
let json;

function failed(reason) {
    stage = Stages.INIT;
    console.log(json)
    dom.getElementById("main").innerHTML = "<span style='color: red;'>" + 
        `Failed to perform action: ${reason}</span>`;
    stage_layout();
}

function uploadCSV(formdata) {
    formdata.append("delimit", dom.getElementById("delimit").value);
    formdata.append("first_row", dom.getElementById("columns").checked);
    formdata.append("enclosed_by", dom.getElementById("enclose").value);
    formdata.append("rows", dom.getElementById("count").value);
    let selector = dom.querySelector('#database');
    formdata.append("database", selector.options[selector.selectedIndex].value);
    formdata.append("table_name", dom.getElementById("table").value);
    formdata.append("add_id", dom.getElementById("add_id").checked);
    formdata.append("escape", "\\" + dom.getElementById("escape").value);
}

async function stage_layout(json) {
    let main = dom.getElementById("main");
    switch (stage) {
        case Stages.INIT:
            main.innerHTML += `<h1>Import CSV</h1><br><h3>Created By Ewan</h3>
                <div id='inner'><label>Upload CSV File</label><input type='file' id='upload' required>
                <br><label>Delimiter</label><input type='text' id='delimit' value=',' required>
                <br><label>Use first row as column names for table?</label><input type='checkbox' checked id='columns'>
                <br><label>Enclosed By</label><input type='text' value='"' id='enclose'>
                <br><label>Escape Character</label><input type='text' value='n' placeholder='no backslashes' id='escape'>
                <br><label>How many rows to consider in guessing SQL data type (Can't be over the total lines in CSV File!)</label><input type='number' value='10' id='count'>
                <br><label>Select Database</label><select id='database'></select><br><label>Table Name</label><input type='text' value='csv_import' id='table'>
                <br><label>Add ID Column?</label><input type='checkbox' id='add_id'></div><br><button id='next'>Upload</button>`;
                const form = new FormData();
                form.append("action", "database");
                json = await submitForm(form);
                if (!json) alert("Install Broken!");
                for (i in json.databases) {
                    dom.getElementById("database").innerHTML += `<option value='${json.databases[i]}'>${json.databases[i]}</option>`;
                }
            dom.getElementById("next").addEventListener("click", init_stage);
            break;
        case Stages.CREATE:
            main.innerHTML = `<h1>Confirm Query</h1>
                <br><span id='database'>Selected Database: </span>
                <br><textarea style='width: 500px; height: 500px;' id='query' ></textarea>
                <br><button id='next'>Submit Query</button>`;
            dom.getElementById("query").value = json.table;
            dom.getElementById("database").innerText += " " + json.database;
            dom.getElementById("query").value += "\n\n";
            dom.getElementById("query").value += json.loaddata;
            dom.getElementById("next").addEventListener("click", init_stage);
            break;
        case Stages.DONE:
            main.innerHTML = `<h1 id='success'></h1>
            <br><h3>SQL Server responded with: </h3>
            <br><span id='log'></span><br>
            <button id='restart'>Restart</button`;
            for (i = 0; i < json.response.length; i++) {
                dom.getElementById("log").innerText += json.response[i];
                dom.getElementById("log").innerHTML += "<br>";
            }
            dom.getElementById("restart").addEventListener("click", init_stage);
        default:
            break;
    }
}

async function submitForm(data) {
    try {
        const response = await fetch(location.href, {
            method: 'POST',
            body: data
        });
        if (!response.ok) {
            throw new Error(`Error: ${response.status}`);
        }
        const result = await response.json();
        if (result.status != "failure") return result;
        return result.reason;
    } catch (error) {
        console.error(error.message);
        return "JSON parse error!";
    }
}

async function init_stage() {
    switch (stage) {
        case Stages.UPLOAD:
            const fileForm = new FormData();
            if ((dom.getElementById("upload").value) == "") return;
            fileForm.append("action", "upload");
            const csv_file = dom.querySelector("#upload");
            fileForm.append("csv", csv_file.files[0]);
            uploadCSV(fileForm);
            dom.getElementById("main").innerHTML += "Uploading";
            json = await submitForm(fileForm);
            if (typeof json != "object") {
                failed(json);
                break;
            }
            break;
        case Stages.CREATE:
            const form = new FormData();
            form.append("action", "import");
            form.append("database", json.database);
            form.append("query", dom.getElementById("query").value);
            dom.getElementById("main").innerHTML += "Submitting";
            json = await submitForm(form);
            if (typeof json != "object") {
                failed(json);
                break;
            }
            break;
        case Stages.DONE:
            dom.getElementById("main").innerHTML = "";
            stage = Stages.INIT;
            stage_layout();
            break;
        default:
            break;
    }
    stage++;
    stage_layout(json);
}

stage_layout();
init_stage();