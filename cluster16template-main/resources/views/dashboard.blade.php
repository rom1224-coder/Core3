<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

    <title>Dashboard</title>
</head>
<body>

   <!-- nav bar -->
<nav class="fixed bg-white top-0 z-50 w-full shadow">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                    </svg>
                </button>
                <a href="#" class="flex items-center ms-2 md:me-24">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 me-2" alt="Logo">
                    <span class="self-center text-xl font-extrabold sm:text-2xl whitespace-nowrap text-gray-900">CaliCrane</span>
                </a>
            </div>

            <div class="flex items-center">
                <!-- Philippine Time Display - Now beside notification -->
                <div class="hidden md:flex items-center text-white mr-4">
                    <svg class="w-5 h-5 mr-2 text-gray-900" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                    <span id="philippineTime" class="font-bold text-gray-900"></span>
                </div>
            
                <!-- Notification Bell -->
                <button type="button" class="relative mr-4 p-1 text-gray-900 rounded-full hover:bg-gray-800 focus:ring-2 focus:ring-blue-300" data-modal-target="notificationModal" data-modal-toggle="notificationModal">
                    <span class="sr-only">View notifications</span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <div class="absolute inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full -top-1 -right-1">5</div>
                </button>

                <div class="flex items-center ms-3">


                    <div class="z-50 hidden my-4 text-base list-none divide-y divide-gray-100 rounded-sm shadow-sm bg-white shadow" id="dropdown-user">
                        <!-- Profile Image in dropdown -->
                        <div class="flex justify-center items-center p-2">
                            <img class="w-20 h-20 rounded-full shadow-lg object-cover"
                                src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/uploadprof.png') }}"
                                alt="Profile Photo">
                        </div>

                        <!-- User Info -->
                        <div class="px-4 py-3 text-center" role="none">
                            <p class="text-sm font-semibold text-gray-900">
                                {{ Auth::user()->name }} {{ Auth::user()->lastname }}
                            </p>
                            <p class="text-sm font-medium text-gray-500 truncate">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <!-- Dropdown Links -->
                        <ul class="py-1" role="none">
                            <li>
                                <a href="{{ route('profile') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Profile
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('settings') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Settings
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Sign out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<!-- nav bar -->

<!-- Notification Modal -->
<div id="notificationModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
  <div class="relative w-full max-w-md max-h-full">
    <!-- Modal content -->
    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
      <!-- Modal header -->
      <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 bg-white shadow text-white">
        <h3 class="text-xl font-medium">
          Notifications
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="notificationModal">
          <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>
      
      <!-- Modal body -->
      <div class="p-4 md:p-5 max-h-[70vh] overflow-y-auto">
        <!-- Sample Notification Card - Info -->
        <div class="mb-4 p-4 border-l-4 border-blue-500 bg-blue-100 rounded-r-lg shadow">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-blue-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h4 class="text-sm font-semibold text-gray-900">System Update</h4>
              <div class="mt-1 text-sm text-gray-600">System maintenance scheduled for tomorrow at 2:00 PM.</div>
              <div class="mt-2 text-xs text-gray-500">10 minutes ago</div>
            </div>
            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Sample Notification Card - Success -->
        <div class="mb-4 p-4 border-l-4 border-green-500 bg-green-100 rounded-r-lg shadow">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-green-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h4 class="text-sm font-semibold text-gray-900">New User Registration</h4>
              <div class="mt-1 text-sm text-gray-600">A new user has registered to the system.</div>
              <div class="mt-2 text-xs text-gray-500">1 hour ago</div>
            </div>
            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Sample Notification Card - Warning -->
        <div class="mb-4 p-4 border-l-4 border-yellow-500 bg-yellow-100 rounded-r-lg shadow">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-yellow-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h4 class="text-sm font-semibold text-gray-900">Server Warning</h4>
              <div class="mt-1 text-sm text-gray-600">High CPU usage detected on main server.</div>
              <div class="mt-2 text-xs text-gray-500">3 hours ago</div>
            </div>
            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Sample Notification Card - Error -->
        <div class="mb-4 p-4 border-l-4 border-red-500 bg-red-100 rounded-r-lg shadow">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-red-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h4 class="text-sm font-semibold text-gray-900">Connection Error</h4>
              <div class="mt-1 text-sm text-gray-600">Failed to connect to database server.</div>
              <div class="mt-2 text-xs text-gray-500">5 hours ago</div>
            </div>
            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </div>
        
        <!-- Sample Read Notification Card -->
        <div class="mb-4 p-4 border-l-4 border-gray-300 bg-gray-50 rounded-r-lg shadow">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h4 class="text-sm font-semibold text-gray-700">Task Completed</h4>
              <div class="mt-1 text-sm text-gray-500">Weekly report generation completed successfully.</div>
              <div class="mt-2 text-xs text-gray-400">Yesterday</div>
            </div>
            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-700">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </div>
      </div>
      
      <!-- Modal footer -->
      <div class="flex items-center justify-between p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
        <button type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
          Mark all as read
        </button>
        <button type="button" class="ms-3 text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600" data-modal-hide="notificationModal">
          Close
        </button>
      </div>
    </div>
  </div>
</div>

    <!-- side bar -->
    <aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full sm:translate-x-0 bg-gray-900 shadow shadow-xl" aria-label="Sidebar">
        <div class="h-full px-4 pb-4 overflow-y-auto bg-gray-900 shadow">
            <!-- Title -->
            <div class="flex justify-center items-center mb-6">
                <h1 class="text-3xl font-bold text-white tracking-wide">Administrative</h1>
            </div>

            <!-- Navigation Links -->
            <ul class="space-y-2 text-sm font-medium text-white">
                <!-- Dashboard -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m-4 4h14a2 2 0 002-2V10a2 2 0 00-2-2h-4l-2-2m-2 2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="ml-4">Dashboard</span>
                    </a>
                </li>

                <!-- User Management -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        <span class="ml-4">User Management</span>
                    </a>
                </li>

                <!-- Facility Management -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10l9-6 9 6v8a2 2 0 01-2 2h-3m-6 0H5a2 2 0 01-2-2v-8z"/>
                        </svg>
                        <span class="ml-4">Facility Management</span>
                    </a>
                </li>

                <!-- Audit Trails & Logs -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4h6v4m-6 0H5a2 2 0 01-2-2v-6a2 2 0 012-2h14a2 2 0 012 2v6a2 2 0 01-2 2h-4m-6 0h6"/>
                        </svg>
                        <span class="ml-4 text-black">Audit Trails & Logs</span>
                    </a>
                </li>

                <!-- Archiving Management -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4V4z"/>
                        </svg>
                        <span class="ml-4">Archiving Management</span>
                    </a>
                </li>

                <!-- Document & File Manager -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4h6v4m-6 0H5a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h4l2 2h3a2 2 0 012 2v8a2 2 0 01-2 2h-4m-6 0h6"/>
                        </svg>
                        <span class="ml-4">Document & File Manager</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside><!-- side bar -->
    <aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full sm:translate-x-0 bg-gray-900 shadow shadow-xl" aria-label="Sidebar">
        <div class="h-full px-4 pb-4 overflow-y-auto bg-gray-900 shadow">
            <!-- Title -->
            <div class="flex justify-center items-center mb-6">
                <h1 class="text-3xl font-bold text-white tracking-wide">Core 3</h1>
            </div>

            <!-- Navigation Links -->
            <ul class="space-y-2 text-sm font-medium text-white">
                <!-- Dashboard -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m-4 4h14a2 2 0 002-2V10a2 2 0 00-2-2h-4l-2-2m-2 2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="ml-4">Dashboard</span>
                    </a>
                </li>

                <!-- Billing and Invoicing -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--medical-icon" preserveAspectRatio="xMidYMid meet" fill="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M19.329 46.044c-.573-.156-.573-.14-1.195-.277v-2.521c.846.083 1.462.755 1.463 1.495l2.24.001c0-1.693-1.41-3.387-3.703-3.682v-1.339h-2.145v1.339c-2.162.286-3.566 1.899-3.566 3.336c0 1.451.936 2.589 2.288 2.962c.529.145.805.223 1.298.318v2.688c-.988-.203-1.481-1.053-1.481-1.693h-2.286c0 1.423 1.459 3.601 3.747 3.863v1.434h2.145v-1.434c2.371-.31 3.809-1.544 3.809-3.343c0-1.171-.481-2.567-2.614-3.147zm-3.34-.67c-.959-.171-1.224-.581-1.224-1.023c0-.516.65-1.014 1.224-1.081v2.104zm2.171 4.981v-2.272c.947.136 1.547.543 1.547 1.128c0 .517-.558 1.107-1.547 1.144z" fill="#ffffff"></path><path d="M56.073.549H8.458C4.105.549.56 4.094.56 8.451V56.06c0 4.358 3.545 7.902 7.898 7.902h47.615c4.355 0 7.9-3.544 7.9-7.902V8.451c0-4.356-3.545-7.902-7.9-7.902zM46.748 8.7a3.83 3.83 0 0 1 0 7.659a3.828 3.828 0 0 1-3.828-3.829a3.829 3.829 0 0 1 3.828-3.83zm-28.285.171a3.77 3.77 0 1 1-.002 7.54a3.77 3.77 0 0 1 .002-7.54zm-7.869 12.708c.568-1.875 2.423-3.863 4.855-3.863h6.028c2.431 0 4.286 1.988 4.853 3.864l2.126 7.752h-3.314l-1.76-6.392h-1.486l1.717 6.392h-10.3l1.717-6.392h-1.486l-1.761 6.392H8.469l2.124-7.752zm6.476 34.233a8.973 8.973 0 1 1 0-17.946a8.973 8.973 0 0 1 0 17.946zm39.365-19.994l-4.438.002v17.745a2.256 2.256 0 0 1-2.258 2.246a2.247 2.247 0 0 1-2.245-2.246V35.822h-1.431v17.743a2.248 2.248 0 0 1-2.248 2.246a2.255 2.255 0 0 1-2.256-2.246V35.823l-33.461.01v-4.3H41.56V21.47l-7.148 8.464c-1.504 1.737-4.181-.433-2.673-2.29l7.407-8.899c.479-.477.909-1.067 2.677-1.067h9.018a3.406 3.406 0 0 1 3.407 3.404l-.006 10.452h2.194v4.285z" fill="#ffffff"></path></g></svg>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        <span class="ml-4">Billing and Invoicing</span>
                    </a>
                </li>

                <!-- Record and Payment Management -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition min-w-0">
                        <svg fill="#ffffff" xmlns="http://www.w3.org/2000/svg" 
                         class="w-7 h-7 flex-shrink-0" viewBox="0 0 52 52">
                            <g>
                                <path d="M17.2,11.6h17.6c0.9,0,1.6-0.7,1.6-1.6V6.8c0-2.6-2.2-4.8-4.8-4.8H20.4c-2.6,0-4.8,2.2-4.8,4.8V10 C15.6,10.9,16.3,11.6,17.2,11.6z"></path>
                                <path d="M43.6,6H42c-0.5,0-0.8,0.3-0.8,0.8V10c0,3.5-2.9,6.4-6.4,6.4H17.2c-3.5,0-6.4-2.9-6.4-6.4V6.8 
                                C10.8,6.3,10.5,6,10,6H8.4c-2.6,0-4.8,2.2-4.8,4.8v34.4c0,2.6,2.2,4.8,4.8,4.8h35.2c2.6,0,4.8-2.2,4.8-4.8V10.8 
                                C48.4,8.2,46.2,6,43.6,6z M34,30.4L21.2,43.2l-5.6,1.6l1.6-5.5l12.8-12.8l4.1,4.2L34,30.4z"></path>
                           </g>
                       </svg>
                       <span class="ml-4 flex-1 min-w-0 break-words whitespace-normal">
                            Record and Payment Management
                       </span>
                    </a>
               </li>


                <!-- Schedule Preventive Maintenance -->
<li>
    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition min-w-0">
        <svg version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg" 
             class="w-7 h-7 flex-shrink-0" xmlns:xlink="http://www.w3.org/1999/xlink" 
             viewBox="0 0 512 512" xml:space="preserve" fill="#ffffff">
            <g>
                <rect x="119.256" y="222.607" width="50.881" height="50.885"></rect>
                <rect x="341.863" y="222.607" width="50.881" height="50.885"></rect>
                <rect x="267.662" y="222.607" width="50.881" height="50.885"></rect>
                <rect x="119.256" y="302.11" width="50.881" height="50.885"></rect>
                <rect x="267.662" y="302.11" width="50.881" height="50.885"></rect>
                <rect x="193.46" y="302.11" width="50.881" height="50.885"></rect>
                <rect x="341.863" y="381.612" width="50.881" height="50.885"></rect>
                <rect x="267.662" y="381.612" width="50.881" height="50.885"></rect>
                <rect x="193.46" y="381.612" width="50.881" height="50.885"></rect>
                <path d="M439.277,55.046h-41.376v39.67c0,14.802-12.195,26.84-27.183,26.84h-54.025
                    c-14.988,0-27.182-12.038-27.182-26.84v-39.67h-67.094v39.297
                    c0,15.008-12.329,27.213-27.484,27.213h-53.424
                    c-15.155,0-27.484-12.205-27.484-27.213V55.046H72.649
                    c-26.906,0-48.796,21.692-48.796,48.354v360.246
                    c0,26.661,21.89,48.354,48.796,48.354h366.628
                    c26.947,0,48.87-21.692,48.87-48.354V103.4
                    C488.147,76.739,466.224,55.046,439.277,55.046z 
                    M453.167,462.707c0,8.56-5.751,14.309-14.311,14.309H73.144
                    c-8.56,0-14.311-5.749-14.311-14.309V178.089h394.334V462.707z">
                </path>
                <path d="M141.525,102.507h53.392c4.521,0,8.199-3.653,8.199-8.144v-73.87
                    c0-11.3-9.27-20.493-20.666-20.493h-28.459
                    c-11.395,0-20.668,9.192-20.668,20.493v73.87
                    C133.324,98.854,137.002,102.507,141.525,102.507z">
                </path>
                <path d="M316.693,102.507h54.025c4.348,0,7.884-3.513,7.884-7.826V20.178
                    C378.602,9.053,369.474,0,358.251,0H329.16
                    c-11.221,0-20.349,9.053-20.349,20.178v74.503
                    C308.81,98.994,312.347,102.507,316.693,102.507z">
                </path>
            </g>
        </svg>
        <span class="ml-4 flex-1 min-w-0 break-words whitespace-normal">
            Schedule Preventive Maintenance
        </span>
    </a>
</li>


<!-- Contract and Permit Management -->
<li>
    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition min-w-0">
        <svg fill="#ffffff" height="200px" width="200px" version="1.1" id="Capa_1" 
             xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 flex-shrink-0" 
             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 489.6 489.6" xml:space="preserve">
            <g>
                <g>
                    <polygon points="311.6,437.9 182.2,472.5 191.6,437.9 44.7,437.9 44.7,51.7 337.7,51.7 337.7,219.9 382.4,175.2 382.4,3.1 0,3.1 0,486.5 382.4,486.5 382.4,369.2 "></polygon>
                    <polygon points="235.1,364.9 214.9,439.5 289.9,419.7 "></polygon>
                    <polygon points="425.5,164.7 246.7,343.5 247.1,343.9 310.9,407.6 311.3,407.6 489.6,228.9 "></polygon>
                    <path d="M292.6,105.3H91.7c-6.2,0-11.7,5.1-11.7,11.7c0,6.2,5.1,11.7,11.7,11.7h200.9c6.2,0,11.7-5.1,11.7-11.7C304.3,110.7,298.8,105.3,292.6,105.3z"></path>
                    <path d="M292.6,176.4H91.7c-6.2,0-11.7,5.1-11.7,11.7c0,6.2,5.1,11.7,11.7,11.7h200.9c6.2,0,11.7-5.1,11.7-11.7C304.3,181.8,298.8,176.4,292.6,176.4z"></path>
                    <path d="M304.3,259.2c0-6.2-5.1-11.7-11.7-11.7H91.7c-6.2,0-11.7,5.1-11.7,11.7c0,6.2,5.1,11.7,11.7,11.7h200.9C298.8,270.8,304.3,265.4,304.3,259.2z"></path>
                </g>
            </g>
        </svg>
        <span class="ml-4 flex-1 min-w-0 break-words whitespace-normal">
            Contract and Permit Management
        </span>
    </a>
</li>


                <!-- Reporting and Analytics -->
                <li>
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-900 transition">
                        <svg version="1.1" id="Uploaded to svgrepo.com" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve" fill="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .stone_een{fill:#ffffff;} .st0{fill:#ffffff;} </style> <path class="stone_een" d="M15,5L15,5c0-0.552-0.448-1-1-1h-1.051C12.982,4.162,13,4.329,13,4.5v2C13,7.878,11.879,9,10.5,9 c-0.107,0-0.215-0.007-0.325-0.021C8.935,8.82,8,7.732,8,6.448V6.303c0-0.764,0.549-1.446,1.307-1.541 C9.552,4.731,9.787,4.76,10,4.836V4.5C10,4.224,10.224,4,10.5,4S11,4.224,11,4.5v1.972c0,0.25-0.171,0.482-0.418,0.522 C10.554,6.998,10.527,7,10.5,7C10.224,7,10,6.775,10,6.5V6.25c0-0.304-0.271-0.544-0.584-0.493C9.17,5.797,9,6.028,9,6.277v0.162 c0,0.778,0.566,1.472,1.34,1.553C10.394,7.997,10.447,8,10.5,8C11.327,8,12,7.327,12,6.5v-2C12,3.672,11.328,3,10.5,3 C9.848,3,9.298,3.419,9.092,4H8.051H6C5.448,4,5,4.448,5,5v10c0,0.552,0.448,1,1,1h8c0.552,0,1-0.448,1-1L15,5L15,5z M11.5,13h-3 C8.224,13,8,12.776,8,12.5C8,12.224,8.224,12,8.5,12h3c0.276,0,0.5,0.224,0.5,0.5C12,12.776,11.776,13,11.5,13z M11.5,11h-3 C8.224,11,8,10.776,8,10.5C8,10.224,8.224,10,8.5,10h3c0.276,0,0.5,0.224,0.5,0.5C12,10.776,11.776,11,11.5,11z M30,25.618V26 c0,1.657-1.343,3-3,3H5c-1.657,0-3-1.343-3-3v-0.382C2.734,26.458,3.8,27,5,27h22C28.2,27,29.266,26.458,30,25.618z M5,26h22 c1.657,0,3-1.343,3-3V8c0-1.657-1.343-3-3-3H16v10c0,1.103-0.897,2-2,2H6c-1.103,0-2-0.897-2-2V5.184C2.837,5.597,2,6.696,2,8v15 C2,24.657,3.343,26,5,26z M5.5,22h2.793l2.854-2.854C11.24,19.053,11.367,19,11.5,19h3.793l2.854-2.854 c0.195-0.195,0.512-0.195,0.707,0L20.707,18h1.586l3-3H22.5c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h4 c0.065,0,0.13,0.013,0.191,0.038c0.122,0.051,0.22,0.148,0.271,0.271C26.987,14.37,27,14.435,27,14.5v4c0,0.276-0.224,0.5-0.5,0.5 S26,18.776,26,18.5v-2.793l-3.146,3.146C22.76,18.947,22.633,19,22.5,19h-2c-0.133,0-0.26-0.053-0.354-0.146L18.5,17.207 l-2.646,2.646C15.76,19.947,15.633,20,15.5,20h-3.793l-2.854,2.854C8.76,22.947,8.633,23,8.5,23h-3C5.224,23,5,22.776,5,22.5 S5.224,22,5.5,22z"></path> </g></svg>
                        
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4h6v4m-6 0H5a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h4l2 2h3a2 2 0 012 2v8a2 2 0 01-2 2h-4m-6 0h6"/>
                        </svg>
                        <span class="ml-4">Reporting and Analytics</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
    <!-- sidebar -->

    <!-- content -->
    <div class="p-4 sm:ml-64">
        <div class="p-4   rounded-lg dark:border-gray-700 mt-14">

            <!-- breadcrumb -->
            <div class="flex mb-5" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                    <a href="#" class="inline-flex items-center text-sm font-medium text-gray-900 hover:text-blue-600">
                        <svg class="w-3 h-3 mr-2.5 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                        </svg>
                    Core 3
                    </a>
                    </li>
                    <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-900 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <a href="#" class="ml-1 text-sm font-medium text-black text-gray-900 hover:text-blue-900 md:ml-2">Dashboard</a>
                    </div>
                    </li>
                </ol>
            </div>

            <!-- breadcrumb -->
        
            <!-- Main Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- User Management -->
                <div class="bg-gray-50 rounded-2xl shadow-lg border-l-4 border-gray-900 p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-bold text-gray-900">👤 User Management</h2>
                        <span class="text-sm bg-gray-800 text-white px-2 py-1 rounded-full">Module</span>
                    </div>
                    <p class="text-gray-600 mb-3">Manage user roles, permissions, and accounts.</p>
                    <div class="text-sm">
                        <span class="block text-lg font-bold text-gray-800">Ulbata, Aemejie A.</span>
                        <span class="text-gray-500">Administrator in Charge</span>
                    </div>
                </div>

                <!-- Facility Management -->
                <div class="bg-gray-50 rounded-2xl shadow-lg border-l-4 border-gray-900 p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-bold text-gray-900">🏢 Facility Management</h2>
                        <span class="text-sm bg-gray-800 text-white px-2 py-1 rounded-full">Module</span>
                    </div>
                    <p class="text-gray-600 mb-3">Oversee office equipment, rooms, and maintenance.</p>
                    <div class="text-sm">
                        <span class="block text-lg font-bold text-gray-800">Nuqui, Christan M.</span>
                        <span class="text-gray-500">Administrator in Charge</span>
                    </div>
                </div>

                <!-- Audit Trails and Logs -->
                <div class="bg-gray-50 rounded-2xl shadow-lg border-l-4 border-gray-900 p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-bold text-gray-900">📊 Audit Trails & Logs</h2>
                        <span class="text-sm bg-gray-800 text-white px-2 py-1 rounded-full">Module</span>
                    </div>
                    <p class="text-gray-600 mb-3">Track system access and changes for accountability.</p>
                    <div class="text-sm">
                        <span class="block text-lg font-bold text-gray-800">Villanueva, Marx Joma M.</span>
                        <span class="text-gray-500">Administrator in Charge</span>
                    </div>
                </div>

                <!-- Archiving Management -->
                <div class="bg-gray-50 rounded-2xl shadow-lg border-l-4 border-gray-900 p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-bold text-gray-900">🗄️ Archiving Management</h2>
                        <span class="text-sm bg-gray-800 text-white px-2 py-1 rounded-full">Module</span>
                    </div>
                    <p class="text-gray-600 mb-3">Store, retrieve, and preserve critical records.</p>
                    <div class="text-sm">
                        <span class="block text-lg font-bold text-gray-800">Estorba, Mark John M.</span>
                        <span class="text-gray-500">Administrator in Charge</span>
                    </div>
                </div>

                <!-- Document and File Manager -->
                <div class="bg-gray-50 rounded-2xl shadow-lg border-l-4 border-gray-900 p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-bold text-gray-900">📁 Document & File Manager</h2>
                        <span class="text-sm bg-gray-800 text-white px-2 py-1 rounded-full">Module</span>
                    </div>
                    <p class="text-gray-600 mb-3">Organize and manage digital documents securely.</p>
                    <div class="text-sm">
                        <span class="block text-lg font-bold text-gray-800">Sy, Makhiyo Trish T.</span>
                        <span class="text-gray-500">Administrator in Charge</span>
                    </div>
                </div>

            </div>
            <!-- Main Content -->    
        </div>
    </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
<script>
    function displayPhilippineTime() {
        // Create a date object for Philippine time (UTC+8)
        const options = {
            timeZone: 'Asia/Manila',
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };

        // Get the formatted date and time string
        const philippineDateTime = new Date().toLocaleString('en-PH', options);

        // Update the element with the current time
        const timeElement = document.getElementById('philippineTime');
        if (timeElement) {
            timeElement.textContent = philippineDateTime;
        }
    }

    // Initial call to display the time
    displayPhilippineTime();

    // Update the time every second
    setInterval(displayPhilippineTime, 1000);

    // Add event listener to ensure the function runs after DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
    displayPhilippineTime();
    });
</script>

</html>