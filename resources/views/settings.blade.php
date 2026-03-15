@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="space-y-1">
        <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Settings</h2>
        <p class="text-slate-500 font-medium">Manage your account and application preferences</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="lg:col-span-1 space-y-3">
            <button class="flex items-center gap-4 w-full p-5 rounded-2xl transition-all bg-indigo-600 text-white shadow-xl shadow-indigo-100">
                <div class="text-white">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm tracking-tight">Profile</span>
            </button>
            <button class="flex items-center gap-4 w-full p-5 rounded-2xl transition-all text-slate-600 hover:bg-white hover:shadow-sm">
                <div class="text-indigo-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.868 12.683A17.925 17.925 0 0112 21c7.962 0 12-1.21 12-2.683m-12 2.683a17.925 17.925 0 01-7.132-8.317M12 21V9m0 0l8.66-4.33M12 9L3.34 4.67M12 9v12"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm tracking-tight">Notifications</span>
            </button>
            <button class="flex items-center gap-4 w-full p-5 rounded-2xl transition-all text-slate-600 hover:bg-white hover:shadow-sm">
                <div class="text-indigo-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm tracking-tight">Security</span>
            </button>
            <button class="flex items-center gap-4 w-full p-5 rounded-2xl transition-all text-slate-600 hover:bg-white hover:shadow-sm">
                <div class="text-indigo-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm tracking-tight">Language</span>
            </button>
            <button class="flex items-center gap-4 w-full p-5 rounded-2xl transition-all text-slate-600 hover:bg-white hover:shadow-sm">
                <div class="text-indigo-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm tracking-tight">Data & Storage</span>
            </button>
            <div class="pt-4 mt-4 border-t border-slate-100">
<<<<<<< Updated upstream
                <button class="flex items-center gap-3 w-full p-4 rounded-2xl text-rose-600 hover:bg-rose-50 transition-all font-bold text-sm">
=======
                <button class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-rose-600 hover:bg-rose-50 transition-all font-bold text-md">
>>>>>>> Stashed changes
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Sign Out
                </button>
            </div>
        </div>

        <div class="lg:col-span-3 space-y-8">
            <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-10">
                <div class="space-y-8">
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Profile Information</h3>
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-bold uppercase tracking-widest">Active Account</span>
                    </div>

                    <div class="flex items-center gap-8">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-[2rem] bg-indigo-100 overflow-hidden border-4 border-white shadow-xl">
                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=DrSmith" alt="Doctor" class="w-full h-full object-cover" />
                            </div>
                            <button class="absolute -bottom-2 -right-2 p-3 bg-indigo-600 text-white rounded-2xl shadow-lg hover:bg-indigo-700 transition-all border-4 border-white">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="space-y-2">
                            <h4 class="text-xl font-bold text-slate-900">Dr. John Smith</h4>
                            <p class="text-slate-500 font-medium">Senior Oncologist • City General Hospital</p>
                            <div class="flex gap-3 pt-2">
                                <button class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-xs hover:bg-indigo-100 transition-all border border-indigo-100">
                                    Change Photo
                                </button>
                                <button class="px-5 py-2 text-slate-500 rounded-xl font-bold text-xs hover:bg-slate-50 transition-all">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">First Name</label>
                            <input
                                type="text"
                                value="John"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Last Name</label>
                            <input
                                type="text"
                                value="Smith"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                            <input
                                type="email"
                                value="dr.smith@citygeneral.com"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Phone Number</label>
                            <input
                                type="tel"
                                value="+1 (555) 123-4567"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Specialization</label>
                            <input
                                type="text"
                                value="Senior Oncologist"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Medical License ID</label>
                            <input
                                type="text"
                                value="MD-90210"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-10 border-t border-slate-100">
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">Clinic Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Clinic Name</label>
                            <input
                                type="text"
                                value="City General Oncology Center"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                        <div class="space-y-2.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Address</label>
                            <input
                                type="text"
                                value="123 Medical Plaza, Suite 400"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
                            />
                        </div>
                    </div>
                </div>

                <div class="pt-10 border-t border-slate-100 flex justify-end gap-4">
                    <button class="px-8 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all">
                        Cancel
                    </button>
                    <button class="px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
                        Save Changes
                    </button>
                </div>
            </div>

            <div class="bg-rose-50 p-8 rounded-[2rem] border border-rose-100 flex items-center justify-between">
                <div class="space-y-1">
                    <h4 class="font-bold text-rose-900">Delete Account</h4>
                    <p class="text-rose-700 text-sm font-medium">Permanently remove your account and all clinical data.</p>
                </div>
                <button class="px-6 py-3 bg-rose-600 text-white rounded-2xl font-bold text-sm hover:bg-rose-700 transition-all shadow-lg shadow-rose-100">
                    Deactivate
                </button>
            </div>
        </div>
    </div>
</div>
@endsection