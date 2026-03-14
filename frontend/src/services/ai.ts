import { GoogleGenAI, Type } from "@google/genai";

export async function transcribeAudio(audioBlob: Blob): Promise<string> {
  const ai = new GoogleGenAI({ apiKey: process.env.GEMINI_API_KEY || "" });
  
  // Convert blob to base64
  const reader = new FileReader();
  const base64Promise = new Promise<string>((resolve) => {
    reader.onloadend = () => {
      const base64 = (reader.result as string).split(',')[1];
      resolve(base64);
    };
  });
  reader.readAsDataURL(audioBlob);
  const base64Data = await base64Promise;

  try {
    const response = await ai.models.generateContent({
      model: "gemini-3-flash-preview",
      contents: [
        {
          inlineData: {
            mimeType: audioBlob.type,
            data: base64Data,
          },
        },
        {
          text: "Transcribe this medical consultation audio accurately. Identify the doctor and the patient if possible. Return only the transcript text.",
        },
      ],
    });

    return response.text || "Could not transcribe audio.";
  } catch (error) {
    console.error("Transcription error:", error);
    return "Error transcribing audio.";
  }
}

export async function analyzeTranscript(transcript: string) {
  if (!transcript) return { symptoms: "", summary: "", soap: { subjective: "", objective: "", assessment: "", plan: "" } };

  const ai = new GoogleGenAI({ apiKey: process.env.GEMINI_API_KEY || "" });

  try {
    const response = await ai.models.generateContent({
      model: "gemini-3-flash-preview",
      contents: `Analyze the following medical consultation transcript. 
      1. Identify key symptoms.
      2. Provide a brief summary for doctor's notes.
      3. Create a structured SOAP note (Subjective, Objective, Assessment, Plan).
      
      Transcript:
      ${transcript}
      
      Return the result in JSON format with keys: 
      "symptoms" (string), 
      "summary" (string),
      "chief_complaint" (string),
      "vitals" (object with keys "blood_pressure", "heart_rate", "temperature" as strings),
      "soap" (object with keys "subjective", "objective", "assessment", "plan" as strings).`,
      config: {
        responseMimeType: "application/json",
        responseSchema: {
          type: Type.OBJECT,
          properties: {
            symptoms: { type: Type.STRING },
            summary: { type: Type.STRING },
            chief_complaint: { type: Type.STRING },
            vitals: {
              type: Type.OBJECT,
              properties: {
                blood_pressure: { type: Type.STRING },
                heart_rate: { type: Type.STRING },
                temperature: { type: Type.STRING },
              },
              required: ["blood_pressure", "heart_rate", "temperature"],
            },
            soap: {
              type: Type.OBJECT,
              properties: {
                subjective: { type: Type.STRING },
                objective: { type: Type.STRING },
                assessment: { type: Type.STRING },
                plan: { type: Type.STRING },
              },
              required: ["subjective", "objective", "assessment", "plan"],
            },
          },
          required: ["symptoms", "summary", "soap"],
        },
      },
    });

    const result = JSON.parse(response.text || "{}");
    return result;
  } catch (error) {
    console.error("AI Analysis error:", error);
    return { 
      symptoms: "Error analyzing transcript", 
      summary: "Error generating summary",
      soap: { subjective: "", objective: "", assessment: "", plan: "" }
    };
  }
}
