import React, { useState } from 'react'
import { Button } from './ui/button'
import { Input } from './ui/input'
import { Textarea } from './ui/textarea'
import { Label } from './ui/label'

export default function PilotForm() {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    city: '',
    basins: '',
    notes: '',
  })
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [submitStatus, setSubmitStatus] = useState(null)

  const handleChange = (e) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setIsSubmitting(true)
    setSubmitStatus(null)

    try {
      // Simulate form submission
      await new Promise((resolve) => setTimeout(resolve, 1000))

      // Log form data (in production, send to API)
      console.log('Form submitted:', formData)

      setSubmitStatus('success')
      setFormData({ name: '', email: '', city: '', basins: '', notes: '' })
    } catch (error) {
      setSubmitStatus('error')
      console.error('Error submitting form:', error)
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <section id="pilot" className="py-20 px-6 bg-blue-50">
      <div className="max-w-2xl mx-auto">
        <h2 className="text-4xl md:text-5xl font-bold text-center mb-4 text-gray-900 font-gilda">
          Request a pilot
        </h2>
        <p className="text-center text-lg text-gray-700 mb-10">
          Try Kwiktrap on a small set of basins and measure the maintenance savings.
        </p>

        <form onSubmit={handleSubmit} className="space-y-6 bg-white p-8 rounded-lg shadow-lg">
          <div className="space-y-2">
            <Label htmlFor="name">Full name *</Label>
            <Input
              id="name"
              name="name"
              type="text"
              value={formData.name}
              onChange={handleChange}
              required
              placeholder="Your full name"
            />
          </div>

          <div className="space-y-2">
            <Label htmlFor="email">Work email *</Label>
            <Input
              id="email"
              name="email"
              type="email"
              value={formData.email}
              onChange={handleChange}
              required
              placeholder="your.email@city.gov"
            />
          </div>

          <div className="space-y-2">
            <Label htmlFor="city">City / Region *</Label>
            <Input
              id="city"
              name="city"
              type="text"
              value={formData.city}
              onChange={handleChange}
              required
              placeholder="Your city or region"
            />
          </div>

          <div className="space-y-2">
            <Label htmlFor="basins">Estimated basins to retrofit *</Label>
            <Input
              id="basins"
              name="basins"
              type="number"
              min="1"
              step="1"
              value={formData.basins}
              onChange={handleChange}
              required
              placeholder="e.g., 50"
            />
          </div>

          <div className="space-y-2">
            <Label htmlFor="notes">Notes</Label>
            <Textarea
              id="notes"
              name="notes"
              value={formData.notes}
              onChange={handleChange}
              rows={4}
              placeholder="Tell us about problem areas or maintenance pain points"
            />
          </div>

          {submitStatus === 'success' && (
            <div className="p-4 bg-green-50 border border-green-200 rounded-md text-green-800">
              Thank you! Your pilot request has been submitted successfully.
            </div>
          )}

          {submitStatus === 'error' && (
            <div className="p-4 bg-red-50 border border-red-200 rounded-md text-red-800">
              There was an error submitting your request. Please try again.
            </div>
          )}

          <Button
            type="submit"
            size="lg"
            disabled={isSubmitting}
            className="w-full text-lg"
          >
            {isSubmitting ? 'Submitting...' : 'Submit request'}
          </Button>
        </form>
      </div>
    </section>
  )
}
