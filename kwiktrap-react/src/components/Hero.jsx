import React from 'react'
import { Button } from './ui/button'

export default function Hero() {
  const scrollToSection = (id) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' })
  }

  return (
    <section className="min-h-screen flex flex-col items-center justify-center px-6 py-20 bg-gradient-to-b from-blue-50 to-white">
      <div className="max-w-4xl mx-auto text-center">
        <h1 className="text-5xl md:text-6xl lg:text-7xl font-bold mb-6 text-gray-900 font-gilda leading-tight">
          Keep storm lines open. Stop floods before they start.
        </h1>
        <p className="text-xl md:text-2xl text-gray-700 mb-8 max-w-3xl mx-auto">
          Kwiktrap is a one-piece aluminum outlet trap that blocks debris at the source and stays mounted through maintenance cycles.
        </p>
        <div className="flex flex-col sm:flex-row gap-4 justify-center mb-12">
          <Button
            size="lg"
            onClick={() => scrollToSection('pilot')}
            className="text-lg px-8"
          >
            Request a Pilot
          </Button>
          <Button
            size="lg"
            variant="outline"
            onClick={() => scrollToSection('product')}
            className="text-lg px-8"
          >
            See the product
          </Button>
        </div>
        <figure className="mt-12">
          <img
            src="/images/kwiktrap-hero.jpg"
            alt="Kwiktrap installed inside a catch basin outlet"
            className="rounded-lg shadow-2xl w-full max-w-3xl mx-auto"
            loading="lazy"
          />
        </figure>
      </div>
    </section>
  )
}
