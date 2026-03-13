import React from 'react';
import { motion } from 'motion/react';
import { Stethoscope, Shield, Zap, Activity, ChevronRight } from 'lucide-react';

export default function Landing({ onStart }: { onStart: () => void }) {
  return (
    <div className="min-h-screen bg-white text-slate-900 font-sans selection:bg-blue-100">
      {/* Navigation */}
      <nav className="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
        <div className="flex items-center gap-2">
          <div className="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
            <Stethoscope size={24} />
          </div>
          <span className="text-2xl font-bold tracking-tight text-slate-800">MedHub</span>
        </div>
        <div className="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
          <a href="#" className="hover:text-blue-600 transition-colors">Clinical Categories</a>
          <a href="#" className="hover:text-blue-600 transition-colors">Resources</a>
          <a href="#" className="hover:text-blue-600 transition-colors">About</a>
          <button 
            onClick={onStart}
            className="bg-slate-900 text-white px-6 py-2.5 rounded-full hover:bg-slate-800 transition-all shadow-md active:scale-95"
          >
            Sign In
          </button>
        </div>
      </nav>

      {/* Hero Section */}
      <main className="max-w-7xl mx-auto px-8 pt-20 pb-32 grid lg:grid-cols-2 gap-16 items-center">
        <motion.div
          initial={{ opacity: 0, x: -20 }}
          animate={{ opacity: 1, x: 0 }}
          transition={{ duration: 0.6 }}
        >
          <h1 className="text-6xl md:text-7xl font-bold text-slate-900 leading-[1.1] tracking-tight mb-8">
            The most <span className="text-blue-600">comprehensive</span> AI clinical assistant.
          </h1>
          <p className="text-xl text-slate-600 leading-relaxed mb-10 max-w-lg">
            Streamline your consultations with real-time transcription, automated symptom identification, and intelligent clinical notes.
          </p>
          <div className="flex flex-wrap gap-4">
            <button 
              onClick={onStart}
              className="bg-blue-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 flex items-center gap-2 group"
            >
              Get Started for Free
              <ChevronRight className="group-hover:translate-x-1 transition-transform" />
            </button>
            <button className="px-8 py-4 rounded-full font-semibold text-lg text-slate-700 hover:bg-slate-100 transition-all">
              View Demo
            </button>
          </div>
        </motion.div>

        <motion.div
          initial={{ opacity: 0, scale: 0.9 }}
          animate={{ opacity: 1, scale: 1 }}
          transition={{ duration: 0.8, delay: 0.2 }}
          className="relative"
        >
          <div className="absolute -inset-4 bg-blue-100/50 rounded-[2rem] blur-3xl -z-10"></div>
          <div className="bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden aspect-video flex items-center justify-center group cursor-pointer">
            <div className="absolute inset-0 bg-gradient-to-tr from-blue-600/10 to-transparent"></div>
            <div className="relative flex flex-col items-center gap-4">
              <div className="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-2xl group-hover:scale-110 transition-transform">
                <Zap size={32} fill="currentColor" />
              </div>
              <span className="font-semibold text-blue-600 uppercase tracking-widest text-sm">Watch Introduction</span>
            </div>
          </div>
        </motion.div>
      </main>

      {/* Features */}
      <section className="bg-slate-50 py-24">
        <div className="max-w-7xl mx-auto px-8 grid md:grid-cols-3 gap-12">
          <FeatureCard 
            icon={<Shield className="text-blue-600" />}
            title="HIPAA Compliant"
            description="Your patient data is encrypted and handled with the highest security standards."
          />
          <FeatureCard 
            icon={<Zap className="text-blue-600" />}
            title="Real-time Analysis"
            description="Get instant symptom identification and clinical summaries during consultations."
          />
          <FeatureCard 
            icon={<Activity className="text-blue-600" />}
            title="Seamless Records"
            description="Automatically sync consultation notes with your existing patient management system."
          />
        </div>
      </section>

      {/* Footer */}
      <footer className="border-t border-slate-100 py-12">
        <div className="max-w-7xl mx-auto px-8 flex flex-col md:flex-row justify-between items-center gap-8">
          <div className="flex items-center gap-2 opacity-50">
            <Stethoscope size={20} />
            <span className="font-bold">MedHub</span>
          </div>
          <p className="text-slate-400 text-sm">© 2026 MedHub Clinical Systems. All rights reserved.</p>
          <div className="flex gap-6 text-slate-400 text-sm">
            <a href="#" className="hover:text-blue-600">Privacy Policy</a>
            <a href="#" className="hover:text-blue-600">Terms of Service</a>
          </div>
        </div>
      </footer>
    </div>
  );
}

function FeatureCard({ icon, title, description }: { icon: React.ReactNode, title: string, description: string }) {
  return (
    <div className="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
      <div className="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mb-6">
        {icon}
      </div>
      <h3 className="text-xl font-bold text-slate-800 mb-3">{title}</h3>
      <p className="text-slate-600 leading-relaxed">{description}</p>
    </div>
  );
}
