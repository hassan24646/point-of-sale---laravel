@extends('layout.app') 
@section('content')

    {{-- <table border="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody id="productTable">
            <!-- Data will be inserted here dynamically -->
        </tbody>
    </table> --}}

    

    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            fetch('http://127.0.0.1:8000/products')  
                .then(response => response.json())  
                .then(data => {
                    console.log(data);
                    let tableBody = document.getElementById("productTable");
                    tableBody.innerHTML = "";  

                    data.forEach(product => {
                        let row = `
                            <tr>
                                <td>${product.id}</td>
                                <td>${product.category_id}</td>
                                <td>${product.name}</td>
                                <td>${product.price}</td>
                                <td>${product.stock}</td>
                                <td><img src="/images/${product.image}" width="50"></td>
                            </tr>
                        `;
                        tableBody.innerHTML += row;  
                    });
                })
                .catch(error => console.error('Error fetching data:', error));
        });
    </script> 
 @endsection --}}
   
    
           {{-- <h2>Product List</h2>
        <p class="mb-4">
            DataTables is a third-party plugin that enhances HTML tables. 
            For more information, visit the 
            <a target="_blank" href="https://datatables.net">official DataTables documentation</a>.
        </p>
    
        <!-- DataTable -->
        <table id="productTable" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be inserted dynamically -->
            </tbody>
        </table>
    
      
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
      
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    
        <script>
            $('#productTable').DataTable({
    "ajax": {
        "url": "http://127.0.0.1:8000/products",
        "type": "GET",
        "dataSrc": ""
    },
    "columns": [
        { "data": "id" },
        { "data": "category_id" },
        { "data": "name" },
        { "data": "price" },
        { "data": "stock" },
        { 
            "data": "image",
            "render": function(data) {
                return `<img src="${data}" width="50" onerror="this.onerror=null;this.src='/images/default.png';">`;
            }
        }
    ]
});

        </script>  --}}
        <h2>Product List</h2>
        <p class="mb-4">
            DataTables is a third-party plugin that enhances HTML tables. 
            For more information, visit the 
            <a target="_blank" href="https://datatables.net">official DataTables documentation</a>.
        </p>
        
        <!-- DataTable -->
        <table id="productTable" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be inserted dynamically -->
            </tbody>
        </table>
        
        <!-- Load jQuery First -->
        {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
        
        <!-- DataTables JS & CSS -->
        {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        
        <script>
        // $(document).ready(function () {
        //     fetch('http://127.0.0.1:8000/products')
        //         .then(response => response.json())
        //         .then(data => {
        //             let tableBody = $("#productTable tbody");
        //             tableBody.empty(); // Clear table before appending new rows
        
        //             data.forEach(product => {
        //                 // Generate correct image path
        //                 let imagePath = product.image 
        //                     ? `http://127.0.0.1:8000/storage/${product.image}`
        //                     : '/images/default.png';
        
        //                 // Create table row
        //                 let row = `
        //                     <tr>
        //                         <td>${product.id}</td>
        //                         <td>${product.category_id}</td>
        //                         <td>${product.name}</td>
        //                         <td>${product.price}</td>
        //                         <td>${product.stock}</td>
        //                         <td><img src="${imagePath}" width="50" onerror="this.onerror=null;this.src='/images/default.png';"></td>
        //                     </tr>
        //                 `;
        
        //                 tableBody.append(row); // Append row to table
        //             });
        
        //             // Initialize DataTables AFTER data is added
        //             $('#productTable').DataTable();
        //         })
        //         .catch(error => console.error('Error fetching data:', error));
        // });
        </script> --}}
        




         @endsection
        
    


