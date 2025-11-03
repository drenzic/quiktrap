import React from 'react'
import { Button } from './ui/button'

export default function Proof() {
  const scrollToSection = (id) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' })
  }

  const benefits = [
    'Compatible with common catch basin geometries.',
    'Shipped in cartons of 16 for easy dispatch and storage.',
    'Field-tested installation workflow with standard tools.',
  ]

  return (
    <section className="py-20 px-6 bg-white">
      <div className="max-w-4xl mx-auto text-center">
        <h2 className="text-4xl md:text-5xl font-bold mb-8 text-gray-900 font-gilda">
          Built for municipal retrofits
        </h2>
        <ul className="text-left max-w-2xl mx-auto mb-10 space-y-3">
          {benefits.map((benefit, index) => (
            <li key={index} className="flex items-start gap-3 text-lg text-gray-700">
              <svg
                className="w-6 h-6 text-blue-600 flex-shrink-0 mt-1"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M5 13l4 4L19 7"
                />
              </svg>
              <span>{benefit}</span>
            </li>
          ))}
        </ul>
        <div className="flex flex-col sm:flex-row gap-4 justify-center">
          <Button
            size="lg"
            onClick={() => scrollToSection('product')}
            className="text-lg px-8"
          >
            Product Details
          </Button>
          <Button
            size="lg"
            variant="outline"
            onClick={() => scrollToSection('pilot')}
            className="text-lg px-8"
          >
            Data & certifications
          </Button>
        </div>
      </div>
    </section>
  )
}
