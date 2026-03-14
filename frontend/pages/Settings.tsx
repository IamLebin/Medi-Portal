import React from 'react';
import { Settings as SettingsIcon, User, Bell, Shield, Globe, Database, LogOut, Camera } from 'lucide-react';

export default function Settings() {
  return (
    <div className="space-y-8">
      <div className="space-y-1">
        <h2 className="text-3xl font-bold text-slate-900 tracking-tight">Settings</h2>
        <p className="text-slate-500 font-medium">Manage your account and application preferences</p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div className="lg:col-span-1 space-y-3">
          <SettingsTab icon={<User size={18} />} label="Profile" active />
          <SettingsTab icon={<Bell size={18} />} label="Notifications" />
          <SettingsTab icon={<Shield size={18} />} label="Security" />
          <SettingsTab icon={<Globe size={18} />} label="Language" />
          <SettingsTab icon={<Database size={18} />} label="Data & Storage" />
          <div className="pt-4 mt-4 border-t border-slate-100">
            <button className="flex items-center gap-3 w-full p-4 rounded-2xl text-rose-600 hover:bg-rose-50 transition-all font-bold text-sm">
              <LogOut size={18} />
              Sign Out
            </button>
          </div>
        </div>

        <div className="lg:col-span-3 space-y-8">
          <div className="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-10">
            <div className="space-y-8">
              <div className="flex items-center justify-between">
                <h3 className="text-2xl font-bold text-slate-900 tracking-tight">Profile Information</h3>
                <span className="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-bold uppercase tracking-widest">Active Account</span>
              </div>
              
              <div className="flex items-center gap-8">
                <div className="relative group">
                  <div className="w-32 h-32 rounded-[2rem] bg-indigo-100 overflow-hidden border-4 border-white shadow-xl">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=DrSmith" alt="Doctor" className="w-full h-full object-cover" />
                  </div>
                  <button className="absolute -bottom-2 -right-2 p-3 bg-indigo-600 text-white rounded-2xl shadow-lg hover:bg-indigo-700 transition-all border-4 border-white">
                    <Camera size={18} />
                  </button>
                </div>
                <div className="space-y-2">
                  <h4 className="text-xl font-bold text-slate-900">Dr. John Smith</h4>
                  <p className="text-slate-500 font-medium">Senior Oncologist • City General Hospital</p>
                  <div className="flex gap-3 pt-2">
                    <button className="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-xs hover:bg-indigo-100 transition-all border border-indigo-100">
                      Change Photo
                    </button>
                    <button className="px-5 py-2 text-slate-500 rounded-xl font-bold text-xs hover:bg-slate-50 transition-all">
                      Remove
                    </button>
                  </div>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                <InputGroup label="First Name" value="John" />
                <InputGroup label="Last Name" value="Smith" />
                <InputGroup label="Email Address" value="dr.smith@citygeneral.com" type="email" />
                <InputGroup label="Phone Number" value="+1 (555) 123-4567" type="tel" />
                <InputGroup label="Specialization" value="Senior Oncologist" />
                <InputGroup label="Medical License ID" value="MD-90210" />
              </div>
            </div>

            <div className="space-y-6 pt-10 border-t border-slate-100">
              <h3 className="text-xl font-bold text-slate-900 tracking-tight">Clinic Details</h3>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                <InputGroup label="Clinic Name" value="City General Oncology Center" />
                <InputGroup label="Address" value="123 Medical Plaza, Suite 400" />
              </div>
            </div>

            <div className="pt-10 border-t border-slate-100 flex justify-end gap-4">
              <button className="px-8 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all">
                Cancel
              </button>
              <button className="px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
                Save Changes
              </button>
            </div>
          </div>

          <div className="bg-rose-50 p-8 rounded-[2rem] border border-rose-100 flex items-center justify-between">
            <div className="space-y-1">
              <h4 className="font-bold text-rose-900">Delete Account</h4>
              <p className="text-rose-700 text-sm font-medium">Permanently remove your account and all clinical data.</p>
            </div>
            <button className="px-6 py-3 bg-rose-600 text-white rounded-2xl font-bold text-sm hover:bg-rose-700 transition-all shadow-lg shadow-rose-100">
              Deactivate
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

function SettingsTab({ icon, label, active = false }: { icon: React.ReactNode, label: string, active?: boolean }) {
  return (
    <button className={`flex items-center gap-4 w-full p-5 rounded-2xl transition-all ${
      active ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-100' : 'text-slate-600 hover:bg-white hover:shadow-sm'
    }`}>
      <div className={`${active ? 'text-white' : 'text-indigo-600'}`}>
        {icon}
      </div>
      <span className="font-bold text-sm tracking-tight">{label}</span>
    </button>
  );
}

function InputGroup({ label, value, type = "text" }: { label: string, value: string, type?: string }) {
  return (
    <div className="space-y-2.5">
      <label className="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">{label}</label>
      <input 
        type={type} 
        defaultValue={value}
        className="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-700 text-sm font-medium focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all shadow-inner"
      />
    </div>
  );
}
