const API = "http://localhost/Onboarding/candidates";

// Get all candidates
async function getCandidates() {

    const response = await fetch(API);

    const data = await response.json();

    console.log(data);

    document.getElementById("result").innerHTML =
        "<pre>" + JSON.stringify(data, null, 4) + "</pre>";
}

// Add Candidate
async function addCandidate() {

    const candidate = {

        cid: document.getElementById("cid").value,
        name: document.getElementById("name").value,
        age: document.getElementById("age").value,
        email: document.getElementById("email").value,
        contact: document.getElementById("contact").value,
        alternative_number: document.getElementById("alternative_number").value,
        pannumber: document.getElementById("pan_number").value

    };

    const response = await fetch(API, {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify(candidate)

    });

    const result = await response.json();

    alert(result.message);

    getCandidates();
}

// Update Candidate
async function updateCandidate() {

    const id = document.getElementById("cid").value;

    const candidate = {

        name: document.getElementById("name").value,
        age: document.getElementById("age").value,
        email: document.getElementById("email").value,
        contact: document.getElementById("contact").value,
        alternative_number: document.getElementById("alternative_number").value,
        pannumber: document.getElementById("pan_number").value

    };

    const response = await fetch(API + "/" + id, {

        method: "PUT",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify(candidate)

    });

    const result = await response.json();

    alert(result.message);

    getCandidates();
}

// Delete Candidate
async function deleteCandidate() {

    const id = document.getElementById("cid").value;

    const response = await fetch(API + "/" + id, {

        method: "DELETE"

    });

    const result = await response.json();

    alert(result.message);

    getCandidates();
}