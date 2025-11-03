import React from 'react'
import Hero from './components/Hero'
import ValueProposition from './components/ValueProposition'
import HowItWorks from './components/HowItWorks'
import Proof from './components/Proof'
import PilotForm from './components/PilotForm'

function App() {
  return (
    <main className="kwiktrap-landing">
      <Hero />
      <ValueProposition />
      <HowItWorks />
      <Proof />
      <PilotForm />
    </main>
  )
}

export default App
