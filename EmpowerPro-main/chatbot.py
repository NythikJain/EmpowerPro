from flask import Flask, render_template, request, jsonify
import openai
import re

def remove_boxed(text):
    return re.sub(r"/boxed\{.*?\}", "", text)

# Example usage
output_text = "This is an example /boxed{content} that needs to be cleaned."
cleaned_text = remove_boxed(output_text)
print(cleaned_text)  # Output: "This is an example  that needs to be cleaned."

app = Flask(__name__)

client = openai.OpenAI(
    api_key="api key here",
    base_url="https://openrouter.ai/api/v1"
)

system_message = "You are an HR assisting an employee with their queries. Answer professionally and accurately."

@app.route("/")
def index():
    return render_template("index.html")

@app.route("/chat", methods=["POST"])
def chat():
    user_input = request.json.get("message")
    if not user_input:
        return jsonify({"response": "Please enter a valid message."})
    
    completion = client.chat.completions.create(
        model="deepseek/deepseek-r1-zero:free",
        messages=[
            {"role": "system", "content": system_message},
            {"role": "user", "content": user_input}
        ]
    )
    
    response = remove_boxed(completion.choices[0].message.content);
    return jsonify({"response": response})

if __name__ == "__main__":
    app.run(debug=True)
