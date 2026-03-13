/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState, useEffect } from 'react';
import { 
  LayoutDashboard, 
  Users, 
  PlusCircle, 
  Stethoscope, 
  LogOut, 
  Menu, 
  X,
  ChevronRight,
  Search,
  FileText,
  Calendar,
  Clock,
  AlertCircle,
  BarChart3,
  Settings as SettingsIcon,
  Bell,
  HelpCircle
} from 'lucide-react';
import { motion, AnimatePresence } from 'motion/react';

// Pages
import Landing from './pages/Landing';
import Dashboard from './pages/Dashboard';
import Patients from './pages/Patients';
import Consultations from './pages/Consultations';
import NewConsultation from './pages/NewConsultation';
import ConsultationDetail from './pages/ConsultationDetail';
import Reports from './pages/Reports';
import Settings from './pages/Settings';
import PatientProfile from './pages/PatientProfile';

export type Page = 'landing' | 'dashboard' | 'patients' | 'consultations' | 'new-consultation' | 'consultation-detail' | 'reports' | 'settings' | 'patient-profile';

export default function App() {
  const [currentPage, setCurrentPage] = useState<Page>('landing');
  const [selectedConsultationId, setSelectedConsultationId] = useState<number | null>(null);
  const [selectedPatientId, setSelectedPatientId] = useState<number | null>(null);
  const [isSidebarOpen, setIsSidebarOpen] = useState(true);

  const navigate = (page: Page, id: number | null = null) => {
    setCurrentPage(page);
    if (page === 'consultation-detail') {
      setSelectedConsultationId(id);
    } else if (page === 'patient-profile') {
      setSelectedPatientId(id);
    }
  };

  if (currentPage === 'landing') {
    return <Landing onStart={() => navigate('dashboard')} />;
  }

  return (
    <div className="min-h-screen bg-slate-50 flex">
      {/* Sidebar */}
      <aside 
        className={`${
          isSidebarOpen ? 'w-64' : 'w-20'
        } bg-slate-50 border-r border-slate-200 transition-all duration-300 flex flex-col z-20`}
      >
        <div className="p-6 flex items-center gap-3">
          <div className="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
            <Stethoscope size={24} />
          </div>
          {isSidebarOpen && <span className="font-bold text-slate-900 text-xl tracking-tight">MediPortal</span>}
        </div>

        <nav className="flex-1 p-4 space-y-2">
          <NavItem 
            icon={<LayoutDashboard size={20} />} 
            label="Dashboard" 
            active={currentPage === 'dashboard'} 
            collapsed={!isSidebarOpen}
            onClick={() => navigate('dashboard')}
          />
          <NavItem 
            icon={<FileText size={20} />} 
            label="Consultations" 
            active={currentPage === 'consultations' || currentPage === 'new-consultation' || currentPage === 'consultation-detail'} 
            collapsed={!isSidebarOpen}
            onClick={() => navigate('consultations')}
          />
          <NavItem 
            icon={<Users size={20} />} 
            label="Patients" 
            active={currentPage === 'patients' || currentPage === 'patient-profile'} 
            collapsed={!isSidebarOpen}
            onClick={() => navigate('patients')}
          />
          <NavItem 
            icon={<BarChart3 size={20} />} 
            label="Reports" 
            active={currentPage === 'reports'} 
            collapsed={!isSidebarOpen}
            onClick={() => navigate('reports')}
          />
          <NavItem 
            icon={<SettingsIcon size={20} />} 
            label="Settings" 
            active={currentPage === 'settings'} 
            collapsed={!isSidebarOpen}
            onClick={() => navigate('settings')}
          />
        </nav>

        {isSidebarOpen && (
          <div className="p-4 m-4 bg-white rounded-2xl border border-slate-200 shadow-sm">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-lg flex items-center justify-center">
                <LayoutDashboard size={20} />
              </div>
              <div>
                <p className="text-xs font-bold text-slate-900">City General</p>
                <p className="text-[10px] text-slate-500">North Wing</p>
              </div>
            </div>
          </div>
        )}
      </aside>

      {/* Main Content */}
      <main className="flex-1 flex flex-col h-screen overflow-hidden bg-white">
        <header className="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-8 shrink-0">
          <div className="flex items-center gap-4">
            <h1 className="text-xl font-bold text-indigo-900 tracking-tight">
              MediPortal
            </h1>
          </div>
          
          <div className="flex items-center gap-6">
            <div className="relative hidden lg:block">
              <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
              <input 
                type="text" 
                placeholder="Search patients, records, or appointments..." 
                className="pl-10 pr-4 py-2 bg-slate-100 border-none rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 w-96 transition-all"
              />
            </div>
            
            <div className="flex items-center gap-4 border-l border-slate-200 pl-6">
              <button className="relative p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                <Bell size={20} />
                <span className="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
              </button>
              <button className="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                <HelpCircle size={20} />
              </button>
              
              <div className="flex items-center gap-3 ml-2">
                <div className="text-right hidden sm:block">
                  <p className="text-sm font-bold text-slate-900 leading-none">Dr. Smith</p>
                  <p className="text-[10px] text-slate-500 mt-1">Senior Oncologist</p>
                </div>
                <div className="w-10 h-10 rounded-xl bg-indigo-100 overflow-hidden border border-indigo-200">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=DrSmith" alt="Doctor" className="w-full h-full object-cover" />
                </div>
              </div>
            </div>
          </div>
        </header>

        <div className="flex-1 overflow-y-auto bg-slate-50/50">
          <AnimatePresence mode="wait">
            <motion.div
              key={currentPage + (selectedConsultationId || '') + (selectedPatientId || '')}
              initial={{ opacity: 0, y: 10 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -10 }}
              transition={{ duration: 0.2 }}
              className="max-w-7xl mx-auto p-8"
            >
              {currentPage === 'dashboard' && <Dashboard onSelectConsultation={(id) => navigate('consultation-detail', id)} onNewConsultation={() => navigate('new-consultation')} />}
              {currentPage === 'patients' && <Patients onSelectPatient={(id) => navigate('patient-profile', id)} />}
              {currentPage === 'consultations' && <Consultations onSelectConsultation={(id) => navigate('consultation-detail', id)} onNewConsultation={() => navigate('new-consultation')} />}
              {currentPage === 'new-consultation' && <NewConsultation onComplete={() => navigate('dashboard')} onBack={() => navigate('consultations')} />}
              {currentPage === 'consultation-detail' && selectedConsultationId && <ConsultationDetail id={selectedConsultationId} onBack={() => navigate('consultations')} />}
              {currentPage === 'reports' && <Reports />}
              {currentPage === 'settings' && <Settings />}
              {currentPage === 'patient-profile' && selectedPatientId && <PatientProfile id={selectedPatientId} onBack={() => navigate('patients')} />}
            </motion.div>
          </AnimatePresence>
        </div>
      </main>
    </div>
  );
}

function NavItem({ icon, label, active, collapsed, onClick }: { 
  icon: React.ReactNode, 
  label: string, 
  active: boolean, 
  collapsed: boolean,
  onClick: () => void 
}) {
  return (
    <button 
      onClick={onClick}
      className={`flex items-center gap-3 w-full p-3 rounded-xl transition-all ${
        active 
          ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' 
          : 'text-slate-600 hover:bg-slate-100'
      }`}
    >
      <div className="shrink-0">{icon}</div>
      {!collapsed && <span className="font-medium">{label}</span>}
    </button>
  );
}

