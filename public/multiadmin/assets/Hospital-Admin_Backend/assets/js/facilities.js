/*
================================================

FACILITIES MODULE

FUNCTIONALITY:

1. Add Facility
2. Edit Facility
3. Delete Facility
4. Image Preview
5. Select Facility Card
6. Save Selected Facilities


BACKEND API REQUIRED:

GET:
api/getFacilities.php


POST:
api/addFacility.php


POST:
api/updateFacility.php


POST:
api/deleteFacility.php


POST:
api/saveSelectedFacilities.php


================================================
*/



let facilities = [];

let selectedFacilities = [];





// ================================
// TEMPORARY DATA
// Replace with API response later
// ================================


facilities = [


{
id:1,

name:"ICU",

description:"Intensive Care Unit facility",

image:createPlaceholderImage("ICU")

},



{
id:2,

name:"OPD",

description:"Out Patient Department facility",

image:createPlaceholderImage("OPD")

}


];







const container =
document.getElementById(
"facilityContainer"
);









// ================================
// CREATE PLACEHOLDER IMAGE
// ================================


function createPlaceholderImage(text){


let svg = `

<svg 
xmlns='http://www.w3.org/2000/svg'
width='500'
height='300'>


<rect
width='100%'
height='100%'
fill='#e5e7eb'
/>


<text
x='50%'
y='50%'
dominant-baseline='middle'
text-anchor='middle'
font-size='40'
fill='#475569'>

${text}

</text>


</svg>

`;



return "data:image/svg+xml;charset=UTF-8,"
+
encodeURIComponent(svg);


}









// ================================
// CLEAR FORM
// ================================


function clearFacilityForm(){


document
.getElementById("facilityName")
.value="";



document
.getElementById("facilityDescription")
.value="";



document
.getElementById("facilityImage")
.value="";



document
.getElementById("editFacilityId")
.value="";



document
.getElementById("modalTitle")
.innerText="Add Facility";



document
.getElementById("createFacility")
.innerText="Create";



let preview =
document.getElementById(
"imagePreview"
);



preview.src="";

preview.style.display="none";


}









// ================================
// RENDER CARDS
// ================================


function renderFacilities(){


container.innerHTML="";



facilities.forEach((facility)=>{



let selected =
selectedFacilities.includes(
facility.id
);




let card =
document.createElement(
"div"
);



card.className=
"facility-card";



if(selected){

card.classList.add(
"selected"
);

}






card.innerHTML = `


<img

src="${facility.image}"

alt="${facility.name}"

>





<div class="card-body">



<h3>

${facility.name}

</h3>




<p>

${facility.description}

</p>





<div class="card-actions">


<button
class="edit-btn">

Edit

</button>



<button
class="delete-btn">

Delete

</button>


</div>






<button
class="select-btn">


${selected ?
"Selected ✓":
"Select Facility"}


</button>



</div>


`;








// ================================
// WHOLE CARD CLICK
// ================================


card.onclick=function(){


toggleFacility(
facility.id
);


};








// EDIT BUTTON


card
.querySelector(".edit-btn")
.onclick=function(e){


e.stopPropagation();


editFacility(
facility.id
);


};







// DELETE BUTTON


card
.querySelector(".delete-btn")
.onclick=function(e){


e.stopPropagation();


deleteFacility(
facility.id
);


};








container.appendChild(
card
);



});



}











// ================================
// SELECT / UNSELECT FACILITY
// ================================


function toggleFacility(id){



if(
selectedFacilities.includes(id)
){


selectedFacilities =
selectedFacilities.filter(
item=>item!==id
);


}

else{


selectedFacilities.push(id);


}



renderFacilities();


}











// ================================
// OPEN ADD MODAL
// ================================


document
.getElementById(
"openFacilityModal"
)
.onclick=function(){


clearFacilityForm();



document
.getElementById(
"facilityModal"
)
.style.display="flex";


};











// ================================
// CLOSE MODAL
// ================================


document
.getElementById(
"closeModal"
)
.onclick=function(){



document
.getElementById(
"facilityModal"
)
.style.display="none";


};











// CLOSE WHEN CLICK OUTSIDE


window.onclick=function(e){


let modal =
document.getElementById(
"facilityModal"
);



if(e.target===modal){


modal.style.display="none";


clearFacilityForm();


}



};









// ================================
// EDIT FACILITY
// ================================


function editFacility(id){



let facility =
facilities.find(
item=>item.id===id
);





document
.getElementById(
"facilityName"
)
.value=
facility.name;





document
.getElementById(
"facilityDescription"
)
.value=
facility.description;





document
.getElementById(
"editFacilityId"
)
.value=id;





document
.getElementById(
"modalTitle"
)
.innerText=
"Edit Facility";




document
.getElementById(
"createFacility"
)
.innerText=
"Update";





document
.getElementById(
"facilityModal"
)
.style.display="flex";


}









// ================================
// DELETE FACILITY
// ================================

function deleteFacility(id){

    if(!confirm("Are you sure you want to delete this facility?")){
        return;
    }

    let formData = new FormData();

    formData.append("id",id);

    fetch("api/facilities/delete.php",{

        method:"POST",

        body:formData

    })
    .then(res=>res.json())
    .then(response=>{

        if(response.status=="success"){

            alert(response.message);

            loadFacilities();

        }else{

            alert(response.message);

        }

    });

}

// ================================
// IMAGE PREVIEW
// ================================


document
.getElementById(
"facilityImage"
)
.onchange=function(e){



let preview =
document.getElementById(
"imagePreview"
);




if(
e.target.files.length>0
){


preview.src =
URL.createObjectURL(
e.target.files[0]
);



preview.style.display="block";


}



};









// ================================
// CREATE / UPDATE FACILITY
// BACKEND READY
// ================================


document
.getElementById("createFacility")
.onclick=function(){



let name =
document.getElementById(
"facilityName"
).value;



let description =
document.getElementById(
"facilityDescription"
).value;



let image =
document.getElementById(
"facilityImage"
);





if(name===""){


alert(
"Enter facility name"
);


return;


}





let editId =
document
.getElementById(
"editFacilityId"
)
.value;





// ================================
// EDIT FACILITY
// ================================


if(editId!==""){



/*

BACKEND API:

updateFacility.php


DATA SENT:


id
facility_name
description
image


*/


let formData =
new FormData();



formData.append(
"id",
editId
);



formData.append(
"facility_name",
name
);



formData.append(
"description",
description
);




if(image.files.length>0){


formData.append(
"image",
image.files[0]
);


}




fetch("api/facilities/update.php", {
    method: "POST",
    body: formData
})
.then(res => res.json())
.then(response => {

    if(response.status == "success"){

        alert(response.message);

        clearFacilityForm();

        document.getElementById("facilityModal").style.display = "none";

        loadFacilities();

    }else{

        alert(response.message);

    }

});

return;

}








// ================================
// ADD NEW FACILITY
// ================================



let formData =
new FormData();



formData.append(
"facility_name",
name
);



formData.append(
"description",
description
);



if(image.files.length>0){


formData.append(
"image",
image.files[0]
);


}







/*

BACKEND CONNECTION


API:

POST

api/addFacility.php



DATA SENT:


facility_name

description

image(File)



Example:


fetch(
"api/addFacility.php",
{
method:"POST",
body:formData
}
)



Backend response expected:


{
status:"success",
id:101,
image:"uploads/facilities/icu.jpg"
}


*/







// TEMPORARY RESPONSE SIMULATION


fetch("api/facilities/save.php", {
    method: "POST",
    body: formData
})
.then(res => res.json())
.then(response => {

    if(response.status == "success"){

        alert("Facility Added Successfully");

        clearFacilityForm();

        document.getElementById("facilityModal").style.display = "none";

        loadFacilities();

    }else{

        alert(response.message);

    }

});




};












// ================================
// SAVE SELECTED FACILITIES
// BACKEND READY
// ================================


document
.getElementById(
"saveFacilities"
)
.onclick=function(){



let data={


facility_ids:selectedFacilities


};




console.log(
"Data going to backend:",
data
);





/*

BACKEND API:


POST:

api/saveSelectedFacilities.php



REQUEST BODY:


{

facility_ids:[1,2,5]

}



Backend will decide:

- User module
- Other admin module
- Public display


*/





alert(
"Selected facilities saved"
);



};


function loadFacilities(){

    fetch("api/facilities/get.php")
    .then(res => res.json())
    .then(response => {

        if(response.status == "success"){

            facilities = response.data;

            renderFacilities();

        }

    });

}


// INITIAL LOAD

loadFacilities();