from google import genai

#masukkan api key di dalam client
clients = genai.Client(api_key="AIzaSyDXOe91ehrv2gNMWG9sIrn51ln25Oc3AM8")

masukan = input("mau tanya apa? ")
response = clients.models.generate_content(
    model = "gemini-2.0-flash",
    contents  = masukan 
)

print(response.text)