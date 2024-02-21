@include("layouts.header")

<!-- Popup for creating a new entry -->
<div id="createPopup"
     class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50 hidden"
     style="z-index: 999;">
    <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col w-full max-w-lg">

        <h1 class="text-2xl font-bold mb-4">Create New Entry</h1>

        <div>
            <input type="email" name="email" placeholder="Enter Email" class="border rounded-md px-3 py-2 mb-4 w-full">

            <div class="flex justify-end">
                <button type="button" onclick="hidePopup('createPopup')"
                        class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel
                </button>
                <button type="button" onclick="saveEntry()"
                        class="px-4 py-2 rounded bg-blue-500 text-white hover:bg-blue-700">Save
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Popup for confirming deletion -->
<div id="deletePopup"
     class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50 hidden"
     style="z-index: 999;">
    <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col" style="width: 90%; max-width: 600px;">

        <h1 class="text-2xl font-bold mb-4">Confirm Deletion</h1>
        <p>Are you sure you want to delete this entry?</p>

        <div class="flex justify-end mt-4">
            <button onclick="hidePopup('deletePopup')"
                    class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel
            </button>
            <button onclick="deleteEntryConfirmed()" class="px-4 py-2 rounded bg-red-500 text-white hover:bg-red-700">
                Delete
            </button>
        </div>
    </div>
</div>

<div class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50">
    <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col"
         style="width: 90%; max-width: 1200px; height: 90%; max-height: 600px;">

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Email Scrapping Management</h1>
            <button onclick="showPopup('createPopup')"
                    class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">Create
            </button>
        </div>

        <table class="w-full bg-white shadow-md rounded my-6">
            <thead>
            <tr class="border-b">
                <th class="text-left p-3 px-5">ID</th>
                <th class="text-left p-3 px-5">Email</th>
                <th class="text-left p-3 px-5">Has Access Token</th>
                <th class="text-left p-3 px-5">Has Refresh Token</th>
                <th class="text-left p-3 px-5">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($list as $row)
                <tr class="border-b hover:bg-gray-100" data-id="{{$row->id}}">
                    <td class="p-3 px-5">{{ $row->id }}</td>
                    <td class="p-3 px-5">{{ $row->email }}</td>
                    <td class="p-3 px-5">{{ $row->access_token ? 'Yes' : 'No' }}</td>
                    <td class="p-3 px-5">{{ $row->refresh_token ? 'Yes' : 'No' }}</td>
                    <td class="p-3 px-5">
                        <button onclick="showDeletePopup('{{ $row->id }}')" class="text-red-500 hover:text-red-700">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@include("layouts.footer")

<script>
    function showPopup(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function hidePopup(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function showDeletePopup(id) {
        document.getElementById('deletePopup').dataset.entryId = id;
        showPopup('deletePopup');
    }

    function saveEntry() {
        const email = document.querySelector("[name='email']").value;

        fetch("{{ route('admin.create-scrapping-email') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({email: email})
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                const id = data.id;

                document.querySelector("table tbody").insertAdjacentHTML("afterbegin",
                    `<tr class="border-b hover:bg-gray-100" data-id="${id}">
                        <td class="p-3 px-5">${id}</td>
                        <td class="p-3 px-5">${email}</td>
                        <td class="p-3 px-5">No</td>
                        <td class="p-3 px-5">No</td>
                        <td class="p-3 px-5">
                            <button onclick="showDeletePopup(${id})" class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>`);

                document.querySelector('input[name="email"]').value = "";
                hidePopup('createPopup');
            })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
    }

    function deleteEntryConfirmed() {
        const id = document.getElementById('deletePopup').dataset.entryId;

        // Execute asynchronous deletion request
        fetch("{{ route('admin.delete-scrapping-email') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({id: id})
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                document.querySelector(`[data-id='${id}']`).remove();
                hidePopup('deletePopup');
            })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
    }
</script>
