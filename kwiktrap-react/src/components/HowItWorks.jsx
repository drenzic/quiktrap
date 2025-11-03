import React from 'react'

export default function HowItWorks() {
  const steps = [
    {
      number: 1,
      title: 'Mount',
      description: 'Position Kwiktrap at the outlet using the keyed screw or hanger bar.',
    },
    {
      number: 2,
      title: 'Protect',
      description: 'The angled face blocks debris while allowing designed flow.',
    },
    {
      number: 3,
      title: 'Maintain',
      description: 'Crews remove accumulated debris during routine checks. Kwiktrap stays put.',
    },
  ]

  return (
    <section id="product" className="py-20 px-6 bg-gray-50">
      <div className="max-w-5xl mx-auto">
        <h2 className="text-4xl md:text-5xl font-bold text-center mb-12 text-gray-900 font-gilda">
          How it works
        </h2>
        <ol className="space-y-6 mb-12">
          {steps.map((step) => (
            <li key={step.number} className="flex gap-4">
              <span className="flex-shrink-0 w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                {step.number}
              </span>
              <div className="flex-1">
                <strong className="text-xl font-bold text-gray-900">{step.title}:</strong>
                <span className="text-lg text-gray-700 ml-2">{step.description}</span>
              </div>
            </li>
          ))}
        </ol>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
          <img
            src="/images/diagram-front.png"
            alt="Front view diagram of Kwiktrap covering the outlet"
            className="rounded-lg shadow-lg w-full"
            loading="lazy"
          />
          <img
            src="/images/diagram-side.png"
            alt="Side view diagram showing flow path and debris interception"
            className="rounded-lg shadow-lg w-full"
            loading="lazy"
          />
        </div>
      </div>
    </section>
  )
}
